<?php
// HireMind Groq Debug Tool - DELETE after use!
include 'config.php';

echo "<pre style='font-family:monospace;background:#111;color:#0f0;padding:20px;font-size:14px;'>";

echo "=== STEP 1: API Key ===\n";
if (empty($groqApiKey)) {
    echo "FAIL: groqApiKey is empty in config.php\n";
} elseif (strpos($groqApiKey, 'YOUR_') !== false) {
    echo "FAIL: Still using placeholder key\n";
} else {
    echo "OK: " . substr($groqApiKey,0,8) . "..." . substr($groqApiKey,-4) . "\n";
}

echo "\n=== STEP 2: cURL ===\n";
if (!function_exists('curl_init')) {
    echo "FAIL: cURL not installed\n"; exit;
}
echo "OK: cURL available\n";

echo "\n=== STEP 3: Simple Groq Ping ===\n";
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => "https://api.groq.com/openai/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_TIMEOUT        => 20,
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $groqApiKey
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "model"      => "llama3-70b-8192",
        "messages"   => [["role"=>"user","content"=>"Say: WORKING"]],
        "max_tokens" => 10
    ]),
]);
$resp   = curl_exec($ch);
$code   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$errno  = curl_errno($ch);
$cerr   = curl_error($ch);
curl_close($ch);

if ($errno) {
    echo "FAIL cURL #{$errno}: {$cerr}\n";
    echo "Server cannot reach api.groq.com — check firewall/outbound rules\n";
} else {
    echo "HTTP Code: {$code}\n";
    $d = json_decode($resp, true);
    if ($code===200 && isset($d['choices'][0]['message']['content'])) {
        echo "OK: Groq replied -> " . $d['choices'][0]['message']['content'] . "\n";
    } elseif (isset($d['error'])) {
        echo "API ERROR: " . $d['error']['message'] . "\n";
        if ($code===401) echo "Key is INVALID/EXPIRED - get new key at console.groq.com\n";
        if ($code===429) echo "Rate limited - wait and retry\n";
    } else {
        echo "Raw: " . htmlspecialchars($resp) . "\n";
    }
}

echo "\n=== STEP 4: Full Analysis Test ===\n";
if ($errno || $code!==200) { echo "Skipped\n"; } else {
    $ch2 = curl_init();
    curl_setopt_array($ch2, [
        CURLOPT_URL            => "https://api.groq.com/openai/v1/chat/completions",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => [
            "Content-Type: application/json",
            "Authorization: Bearer " . $groqApiKey
        ],
        CURLOPT_POSTFIELDS => json_encode([
            "model"       => "llama3-70b-8192",
            "temperature" => 0.4,
            "max_tokens"  => 600,
            "messages"    => [["role"=>"user","content"=>'Analyze candidate: Manvi Verma, Fullstack Developer, Skills: React PHP MySQL, 5 years experience. Return ONLY valid JSON (no markdown):
{"technical_score":85,"communication_score":78,"teamwork_score":80,"leadership_score":75,"retention_score":82,"leaving_risk":"Low","recommendation":"Strong Hire","confidence_score":88,"ai_summary":"...","similar_candidates":"...","hindsight_summary":"...","final_reasoning":"..."}']]
        ]),
    ]);
    $r2 = curl_exec($ch2);
    curl_close($ch2);
    $d2 = json_decode($r2,true);
    $raw = $d2['choices'][0]['message']['content'] ?? 'NO CONTENT';
    echo "Raw AI output:\n---\n" . htmlspecialchars($raw) . "\n---\n";
    $clean = trim(preg_replace('/```json|```/','',$raw));
    $parsed = json_decode($clean, true);
    if ($parsed && isset($parsed['technical_score'])) {
        echo "\nOK JSON parsed:\n";
        foreach($parsed as $k=>$v) echo "  $k: $v\n";
    } else {
        echo "\nFAIL: Could not parse JSON. Error: " . json_last_error_msg() . "\n";
    }
}
echo "</pre>";