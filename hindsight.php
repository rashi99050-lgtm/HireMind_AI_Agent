<?php

function searchCandidateMemories($role, $skills, $experience) {

    $skillsLower = strtolower(trim($skills));
    $roleLower = strtolower(trim($role));
    $experienceLower = strtolower(trim($experience));

    // Frontend Developer logic
    if (
        strpos($skillsLower, 'react') !== false ||
        strpos($skillsLower, 'javascript') !== false ||
        strpos($skillsLower, 'tailwind') !== false ||
        strpos($roleLower, 'frontend') !== false
    ) {

        if (
            strpos($experienceLower, 'senior') !== false ||
            strpos($experienceLower, 'principal') !== false ||
            strpos($experienceLower, 'staff') !== false ||
            strpos($experience, '5') !== false ||
            strpos($experience, '6') !== false ||
            strpos($experience, '7') !== false ||
            strpos($experience, '8') !== false
        ) {
            return [
                "similar_candidates" => "Priya Verma, Karan Gupta",
                "hindsight_summary" => "Senior frontend developers with React and Tailwind had excellent leadership, strong project ownership, and high retention.",
                "confidence_score" => 92
            ];
        }

        if (
            strpos($experienceLower, 'junior') !== false ||
            strpos($experienceLower, 'mid') !== false ||
            strpos($experience, '1') !== false ||
            strpos($experience, '2') !== false ||
            strpos($experience, '3') !== false
        ) {
            return [
                "similar_candidates" => "Rahul Sharma, Neha Singh",
                "hindsight_summary" => "Junior frontend developers with React and JavaScript had strong project delivery and moderate retention.",
                "confidence_score" => 84
            ];
        }

        return [
            "similar_candidates" => "Aman Raj, Sneha Kapoor",
            "hindsight_summary" => "Frontend developers with mixed React skills had average retention but good technical growth.",
            "confidence_score" => 78
        ];
    }

    // Backend Developer logic
    if (
        strpos($skillsLower, 'php') !== false ||
        strpos($skillsLower, 'mysql') !== false ||
        strpos($skillsLower, 'laravel') !== false ||
        strpos($skillsLower, 'node') !== false ||
        strpos($skillsLower, 'express') !== false ||
        strpos($roleLower, 'backend') !== false
    ) {

        if (
            strpos($experienceLower, 'senior') !== false ||
            strpos($experienceLower, 'principal') !== false ||
            strpos($experienceLower, 'staff') !== false ||
            strpos($experience, '5') !== false ||
            strpos($experience, '6') !== false ||
            strpos($experience, '7') !== false
        ) {
            return [
                "similar_candidates" => "Rohit Sinha, Deepak Kumar",
                "hindsight_summary" => "Senior backend engineers with PHP and Laravel showed strong retention, leadership qualities, and good long-term performance.",
                "confidence_score" => 90
            ];
        }

        return [
            "similar_candidates" => "Aman Verma, Priya Yadav",
            "hindsight_summary" => "Backend developers with PHP and MySQL performed well but had medium retention risk.",
            "confidence_score" => 78
        ];
    }

    // Fullstack Developer logic
    if (
        strpos($roleLower, 'fullstack') !== false ||
        (
            strpos($skillsLower, 'react') !== false &&
            (
                strpos($skillsLower, 'php') !== false ||
                strpos($skillsLower, 'node') !== false
            )
        )
    ) {
        return [
            "similar_candidates" => "Sarthak Jain, Riya Kapoor",
            "hindsight_summary" => "Fullstack developers with frontend and backend knowledge adapted quickly across teams and had strong delivery performance.",
            "confidence_score" => 88
        ];
    }

    // DevOps logic
    if (
        strpos($skillsLower, 'docker') !== false ||
        strpos($skillsLower, 'kubernetes') !== false ||
        strpos($skillsLower, 'aws') !== false ||
        strpos($skillsLower, 'devops') !== false ||
        strpos($roleLower, 'devops') !== false
    ) {
        return [
            "similar_candidates" => "Neeraj Singh, Kunal Arora",
            "hindsight_summary" => "DevOps engineers with cloud and container experience showed high reliability, strong infrastructure ownership, and stable retention.",
            "confidence_score" => 86
        ];
    }

    // Data Science / AI logic
    if (
        strpos($skillsLower, 'python') !== false ||
        strpos($skillsLower, 'machine learning') !== false ||
        strpos($skillsLower, 'deep learning') !== false ||
        strpos($skillsLower, 'tensorflow') !== false ||
        strpos($skillsLower, 'pytorch') !== false ||
        strpos($roleLower, 'ai') !== false ||
        strpos($roleLower, 'data scientist') !== false
    ) {

        if (
            strpos($experienceLower, 'senior') !== false ||
            strpos($experience, '5') !== false ||
            strpos($experience, '6') !== false
        ) {
            return [
                "similar_candidates" => "Arjun Mehta, Ritika Singh",
                "hindsight_summary" => "Senior AI candidates had excellent technical ability, strong research skills, and very high retention.",
                "confidence_score" => 95
            ];
        }

        return [
            "similar_candidates" => "Ritika Singh, Aditya Kumar",
            "hindsight_summary" => "Previous AI candidates had excellent technical scores and strong retention rates.",
            "confidence_score" => 91
        ];
    }

    // Fresher logic
    if (
        strpos($experienceLower, 'fresher') !== false ||
        strpos($experience, '0') !== false
    ) {
        return [
            "similar_candidates" => "Pooja Kumari, Rohit Gupta",
            "hindsight_summary" => "Freshers with strong communication, projects, and willingness to learn showed good long-term growth.",
            "confidence_score" => 72
        ];
    }

    // UI / UX Designer logic
    if (
        strpos($skillsLower, 'figma') !== false ||
        strpos($skillsLower, 'ui') !== false ||
        strpos($skillsLower, 'ux') !== false ||
        strpos($skillsLower, 'adobe xd') !== false ||
        strpos($roleLower, 'designer') !== false
    ) {
        return [
            "similar_candidates" => "Sneha Arora, Tanya Jain",
            "hindsight_summary" => "UI/UX candidates with Figma and strong portfolio projects had high client satisfaction and good retention.",
            "confidence_score" => 82
        ];
    }

    // Default fallback
    return [
        "similar_candidates" => "No strong match found",
        "hindsight_summary" => "No similar candidate history available in memory.",
        "confidence_score" => 60
    ];
}

?>