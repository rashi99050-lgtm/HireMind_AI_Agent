<?php
include 'db.php';

$id = mysqli_real_escape_string($conn, $_POST['id']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$role = mysqli_real_escape_string($conn, $_POST['role_applied']);

$sql = "UPDATE candidates SET
    name = '$name',
    email = '$email',
    role_applied = '$role'
    WHERE id = '$id'";

if ($conn->query($sql)) {
    header("Location: candidates.php");
    exit();
} else {
    die("Update Failed: " . $conn->error);
}
?>