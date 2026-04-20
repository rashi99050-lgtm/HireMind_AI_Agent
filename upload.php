<?php
include 'config.php';
include 'db.php';
include 'llm.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Read form inputs
$name       = trim($_POST['name']         ?? '');
$email      = trim($_POST['email']        ?? '');
$role       = trim($_POST['role_applied'] ?? '');
$experience = trim($_POST['experience']   ?? '');
$education  = trim($_POST['education']    ?? '');
$location   = trim($_POST['location']     ?? '');
$skills     = trim($_POST['skills']       ?? '');
$projects   = trim($_POST['projects']     ?? '');
$hr_notes   = trim($_POST['hr_notes']     ?? '');

// 2. File upload
if (empty($_FILES['resume']['name'])) {
    die("No resume file uploaded.");
}

$resumeName = $_FILES['resume']['name'];
$tempName   = $_FILES['resume']['tmp_name'];
$targetDir  = "resume/";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$targetPath = $targetDir . time() . "_" . basename($resumeName);

if (!move_uploaded_file($tempName, $targetPath)) {
    die("Failed to upload file.");
}

// 3. Call Groq AI — one real call, returns everything
$ai = analyzeCandidate(
    $name, $role, $experience, $education,
    $location, $skills, $projects, $hr_notes,
    $groqApiKey
);

// 4. Extract values
$tech_score    = (int) ($ai['technical_score']     ?? 65);
$comm_score    = (int) ($ai['communication_score'] ?? 65);
$team_score    = (int) ($ai['teamwork_score']      ?? 65);
$lead_score    = (int) ($ai['leadership_score']    ?? 60);
$ret_score     = (int) ($ai['retention_score']     ?? 65);
$conf_score    = (int) ($ai['confidence_score']    ?? 50);

$leaving_risk   = $conn->real_escape_string($ai['leaving_risk']       ?? 'Medium');
$recommendation = $conn->real_escape_string($ai['recommendation']     ?? 'Maybe');
$ai_summary     = $conn->real_escape_string($ai['ai_summary']         ?? '');
$similar        = $conn->real_escape_string($ai['similar_candidates'] ?? '');
$hindsight      = $conn->real_escape_string($ai['hindsight_summary']  ?? '');
$final_reason   = $conn->real_escape_string($ai['final_reasoning']    ?? '');

// 5. Escape form inputs
$s_name       = $conn->real_escape_string($name);
$s_email      = $conn->real_escape_string($email);
$s_role       = $conn->real_escape_string($role);
$s_experience = $conn->real_escape_string($experience);
$s_education  = $conn->real_escape_string($education);
$s_location   = $conn->real_escape_string($location);
$s_skills     = $conn->real_escape_string($skills);
$s_projects   = $conn->real_escape_string($projects);
$s_hr_notes   = $conn->real_escape_string($hr_notes);
$s_resume     = $conn->real_escape_string($targetPath);

// 6. Insert into DB
$sql = "INSERT INTO candidates (
    name, email, role_applied,
    experience, education, location,
    skills, projects, hr_notes, resume_file,
    technical_score, communication_score,
    teamwork_score, leadership_score, retention_score,
    leaving_risk, recommendation,
    ai_summary, similar_candidates,
    hindsight_summary, confidence_score, final_reasoning
) VALUES (
    '$s_name', '$s_email', '$s_role',
    '$s_experience', '$s_education', '$s_location',
    '$s_skills', '$s_projects', '$s_hr_notes', '$s_resume',
    '$tech_score', '$comm_score',
    '$team_score', '$lead_score', '$ret_score',
    '$leaving_risk', '$recommendation',
    '$ai_summary', '$similar',
    '$hindsight', '$conf_score', '$final_reason'
)";

if ($conn->query($sql)) {
    header("Location: result.php?id=" . $conn->insert_id);
    exit();
} else {
    die("SQL Error: " . $conn->error);
}
