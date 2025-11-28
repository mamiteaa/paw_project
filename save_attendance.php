<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

$session_id = $_POST["session_id"] ?? null;
$statuses   = $_POST["status"] ?? null;

if (!$session_id || !$statuses) {
    die("Missing data");
}

// Loop through students
foreach ($statuses as $student_id => $status) {

    // Check if attendance already exists (edit mode)
    $check = $conn->prepare("
        SELECT id FROM attendance
        WHERE session_id = :sid AND student_id = :uid
    ");
    $check->execute([
        ":sid" => $session_id,
        ":uid" => $student_id
    ]);

    if ($check->rowCount() > 0) {
        // Update existing record
        $update = $conn->prepare("
            UPDATE attendance 
            SET status = :st
            WHERE session_id = :sid AND student_id = :uid
        ");
        $update->execute([
            ":st" => $status,
            ":sid" => $session_id,
            ":uid" => $student_id
        ]);
    } else {
        // Insert new attendance record
        $insert = $conn->prepare("
            INSERT INTO attendance (session_id, student_id, status)
            VALUES (:sid, :uid, :st)
        ");
        $insert->execute([
            ":sid" => $session_id,
            ":uid" => $student_id,
            ":st" => $status
        ]);
    }
}

echo "<h2>Attendance Saved Successfully!</h2>";
echo "<a href='sessions_list.php'>Back to Sessions</a>";

