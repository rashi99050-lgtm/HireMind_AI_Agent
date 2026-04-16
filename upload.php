<?php
include 'db.php';
include 'llm.php';

$name = $_POST['name'];
$email = $_POST['email'];
$role = $_POST['role_applied'];
$experience = $_POST['experience'];
$education = $_POST['education'];
$location = $_POST['location'];
$skills = $_POST['skills'];
$projects = $_POST['projects'];
$hr_notes = $_POST['hr_notes'];

$resumeName = $_FILES['resume']['name'];
$tempName = $_FILES['resume']['tmp_name'];

$targetPath = "resumes/" . time() . "_" . basename($resumeName);

move_uploaded_file($tempName, $targetPath);

$analysis = analyzeCandidateWithLLM("resume text");

$sql = "INSERT INTO candidates (
    name,
    email,
    role_applied,
    experience,
    education,
    location,
    skills,
    projects,
    hr_notes,
    resume_file,
    technical_score,
    communication_score,
    teamwork_score,
    leadership_score,
    retention_score,
    leaving_risk,
    recommendation
) VALUES (
    '$name',
    '$email',
    '$role',
    '$experience',
    '$education',
    '$location',
    '$skills',
    '$projects',
    '$hr_notes',
    '$targetPath',
    '{$analysis['technical_score']}',
    '{$analysis['communication_score']}',
    '{$analysis['teamwork_score']}',
    '{$analysis['leadership_score']}',
    '{$analysis['retention_score']}',
    '{$analysis['leaving_risk']}',
    '{$analysis['recommendation']}'
)";

$conn->query($sql);

$candidateId = $conn->insert_id;

header("Location: result.php?id=$candidateId");
exit();
?>