<?php
require_once "db_connect.php";

$student_id = $_POST['student_id'] ?? null;
$group_id   = $_POST['group_id'] ?? null;

if (!$student_id || !$group_id) {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
    exit;
}

$conn = connect_db();

$stmt = $conn->prepare("
    INSERT INTO group_students (student_id, group_id)
    VALUES (:sid, :gid)
");
$stmt->execute([
    ":sid" => $student_id,
    ":gid" => $group_id
]);

echo json_encode(["status" => "success", "message" => "Student assigned to group"]);




