<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "db_connect.php";

$course_id     = $_POST['course_id'] ?? null;
$group_id      = $_POST['group_id'] ?? null;
$professor_id  = $_POST['professor_id'] ?? null;

if (!$course_id || !$group_id || !$professor_id) {
    die("<h3 style='color:red'>ERROR: Missing form data</h3>");
}

$conn = connect_db();

// Insert Session
$stmt = $conn->prepare("
    INSERT INTO sessions (course_id, group_id, professor_id, status)
    VALUES (:c, :g, :p, 'open')
");

$stmt->execute([
    ":c" => $course_id,
    ":g" => $group_id,
    ":p" => $professor_id
]);

$session_id = $conn->lastInsertId();

echo "<h2 style='color:green'>Session Created Successfully!</h2>";
echo "<p>Session ID: <b>$session_id</b></p>";
echo "<a href='prof_home.php'>Back to Professor Home</a>";
