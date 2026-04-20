<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

function analyzeCandidate($name, $role, $experience, $education, $location, $skills, $projects, $hr_notes, $groqApiKey) {

    // Build the prompt
    $prompt = 'You are HireMind, an expert AI hiring analyst.

Analyze this candidate and return ONLY a raw JSON object. No markdown. No explanation. No backticks. Just the JSON.

CANDIDATE:
Name: ' . $name . '
Role: ' . $role . '
Experience: ' . $experience . '
Education: ' . $education . '
Location: ' . $location . '
Skills: ' . $skills . '
Projects: ' . $projects . '
HR Notes: ' . $hr_notes . '

RULES:
- technical_score 0-100: depth of skills/tools listed
- communication_score 0-100: clarity of descriptions
- teamwork_score 0-100: collaboration signals
- leadership_score 0-100: leadership/ownership signals
- retention_score 0-100: career stability, likelihood to stay 2+ years
- leaving_risk: "Low" if retention>=75, "Medium" if 50-74, "High" if below 50
- recommendation: "Strong Hire" if average>=82, "Hire" if 70-81, "Maybe" if 55-69, "Reject" if below 55
- confidence_score 0-100: how confident you are given the info
- ai_summary: 3 sentences on real strengths and weaknesses
- similar_candidates: 2-3 names of typical professionals matching this profile
- hindsight_summary: 2 sentences on what typically happens with this type of hire
- final_reasoning: one sentence explaining the recommendation

Return exactly this structure:
{"technical_score":0,"communication_score":0,"teamwork_score":0,"leadership_score":0,"retention_score":0,"leaving_risk":"Medium","recommendation":"Maybe","confidence_score":0,"ai_summary":"","similar_candidates":"","hindsight_summary":"","final_reasoning":""}';

    $payload = [
        "model"       => "llama-3.3-70b-versatile",
        "messages"    => [["role" => "user", "content" => $prompt]],
        "temperature" => 0.3,
        "max_tokens"  => 700
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => "https://api.groq.com/openai/v1/chat/completions",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 40,
        CURLOPT_HTTPHEADER     => [
            "Content-Type: application/json",
            "Authorization: Bearer " . $groqApiKey
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response  = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErrNo = curl_errno($ch);
    $curlErr   = curl_error($ch);
    curl_close($ch);

    // Log everything so you can see in PHP error log
    error_log("[HireMind] HTTP={$httpCode} curlErr={$curlErrNo} response=" . substr($response,0,500));

    if ($curlErrNo) {
        return fallbackResult("cURL error #{$curlErrNo}: {$curlErr}");
    }

    $decoded = json_decode($response, true);

    if (isset($decoded['error'])) {
        return fallbackResult("Groq API: " . ($decoded['error']['message'] ?? 'unknown error') . " (HTTP {$httpCode})");
    }

    $content = trim($decoded['choices'][0]['message']['content'] ?? '');

    // Strip markdown fences if model added them
    $content = preg_replace('/^```json\s*/i', '', $content);
    $content = preg_replace('/^```\s*/i',     '', $content);
    $content = preg_replace('/\s*```$/i',     '', $content);
    $content = trim($content);

    $result = json_decode($content, true);

    if (!$result || !isset($result['technical_score'])) {
        error_log("[HireMind] JSON parse failed. Raw content: " . $content);
        return fallbackResult("JSON parse failed. Model output was: " . substr($content, 0, 200));
    }

    // Clamp numeric scores
    foreach (['technical_score','communication_score','teamwork_score','leadership_score','retention_score','confidence_score'] as $key) {
        $result[$key] = max(0, min(100, (int)($result[$key] ?? 65)));
    }

    return $result;
}

function fallbackResult($reason = "") {
    error_log("[HireMind] Using fallback. Reason: " . $reason);
    return [
        "technical_score"     => 65,
        "communication_score" => 65,
        "teamwork_score"      => 65,
        "leadership_score"    => 60,
        "retention_score"     => 65,
        "leaving_risk"        => "Medium",
        "recommendation"      => "Maybe",
        "confidence_score"    => 50,
        "ai_summary"          => "[AI FAILED] " . $reason,
        "similar_candidates"  => "N/A",
        "hindsight_summary"   => "Analysis unavailable.",
        "final_reasoning"     => "Manual review required."
    ];
}
