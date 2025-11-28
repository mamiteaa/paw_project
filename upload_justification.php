<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

require_once "db_connect.php";
$conn = connect_db();

$student_id = $_SESSION["user_id"];
$session_id = $_POST["session_id"];

// Handle file upload
$target_dir = "justifications/";
if (!is_dir($target_dir)) mkdir($target_dir);

$filename = $target_dir . time() . "_" . basename($_FILES["just_file"]["name"]);
move_uploaded_file($_FILES["just_file"]["tmp_name"], $filename);

// Insert justification
$sql = "INSERT INTO justifications (student_id, session_id, file_path, status)
        VALUES (:sid, :sess, :file, 'pending')";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":sid" => $student_id,
    ":sess" => $session_id,
    ":file" => $filename
]);

header("Location: student_attendance.php");
exit;
