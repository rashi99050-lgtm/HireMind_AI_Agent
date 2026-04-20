<?php
include 'db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="candidates.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// CSV Header Row
fputcsv($output, [
    'ID',
    'Name',
    'Email',
    'Role',
    'Experience',
    'Location',
    'Technical Score',
    'Communication Score',
    'Teamwork Score',
    'Leadership Score',
    'Retention Score',
    'Leaving Risk',
    'Recommendation'
]);

$result = $conn->query("SELECT * FROM candidates ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['role_applied'],
        $row['experience'],
        $row['location'],
        $row['technical_score'],
        $row['communication_score'],
        $row['teamwork_score'],
        $row['leadership_score'],
        $row['retention_score'],
        $row['leaving_risk'],
        $row['recommendation']
    ]);
}

fclose($output);
exit();
?>