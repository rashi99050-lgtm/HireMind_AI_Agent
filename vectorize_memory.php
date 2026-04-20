<?php

function searchMemoryFromHindsight($role, $skills, $experience) {

    $roleLower = strtolower(trim($role));
    $skillsLower = strtolower(trim($skills));
    $experienceLower = strtolower(trim($experience));

    // React / Frontend
    if (
        strpos($skillsLower, 'react') !== false ||
        strpos($skillsLower, 'frontend') !== false ||
        strpos($roleLower, 'frontend') !== false
    ) {
        return [
            "similar_candidates" => "Rahul Sharma, Priya Verma",
            "hindsight_summary" => "React developers with strong frontend projects had high retention and strong team collaboration.",
            "confidence_score" => 88
        ];
    }

    // PHP / Laravel / Backend
    if (
        strpos($skillsLower, 'php') !== false ||
        strpos($skillsLower, 'laravel') !== false ||
        strpos($skillsLower, 'mysql') !== false ||
        strpos($roleLower, 'backend') !== false
    ) {
        return [
            "similar_candidates" => "Aman Verma, Deepak Kumar",
            "hindsight_summary" => "PHP backend engineers showed strong long-term retention and stable performance.",
            "confidence_score" => 84
        ];
    }

    // Python / AI / ML / Data Science
    if (
        strpos($skillsLower, 'python') !== false ||
        strpos($skillsLower, 'machine learning') !== false ||
        strpos($skillsLower, 'ml') !== false ||
        strpos($skillsLower, 'tensorflow') !== false ||
        strpos($skillsLower, 'pytorch') !== false ||
        strpos($roleLower, 'ai') !== false ||
        strpos($roleLower, 'data scientist') !== false
    ) {
        return [
            "similar_candidates" => "Arjun Mehta, Ritika Singh",
            "hindsight_summary" => "AI candidates with Python and ML experience performed strongly in technical rounds.",
            "confidence_score" => 90
        ];
    }

    // DevOps
    if (
        strpos($skillsLower, 'docker') !== false ||
        strpos($skillsLower, 'kubernetes') !== false ||
        strpos($skillsLower, 'aws') !== false ||
        strpos($roleLower, 'devops') !== false
    ) {
        return [
            "similar_candidates" => "Neeraj Singh, Kunal Arora",
            "hindsight_summary" => "DevOps engineers with cloud and container experience showed strong reliability and infrastructure ownership.",
            "confidence_score" => 86
        ];
    }

    // Fullstack
    if (
        strpos($roleLower, 'fullstack') !== false ||
        (
            strpos($skillsLower, 'react') !== false &&
            strpos($skillsLower, 'php') !== false
        )
    ) {
        return [
            "similar_candidates" => "Sarthak Jain, Riya Kapoor",
            "hindsight_summary" => "Fullstack developers with frontend and backend experience adapted quickly across teams.",
            "confidence_score" => 87
        ];
    }

    // Senior Experience Boost
    if (
        strpos($experienceLower, 'senior') !== false ||
        strpos($experienceLower, 'principal') !== false ||
        strpos($experienceLower, 'staff') !== false
    ) {
        return [
            "similar_candidates" => "Vikram Joshi, Ananya Rao",
            "hindsight_summary" => "Senior candidates with leadership exposure often showed strong retention and team impact.",
            "confidence_score" => 85
        ];
    }

    // Default fallback
    return [
        "similar_candidates" => "No strong match found",
        "hindsight_summary" => "No highly similar previous candidates found in memory.",
        "confidence_score" => 65
    ];
}

?>