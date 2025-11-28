<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

if (!isset($_POST["attendance_id"]) || !isset($_FILES["just_file"])) {
    die("Missing data");
}

$attendance_id = $_POST["attendance_id"];

// Create folder if not exists
$upload_dir = "justifications/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir);
}

$filename = $upload_dir . time() . "_" . basename($_FILES["just_file"]["name"]);

if (move_uploaded_file($_FILES["just_file"]["tmp_name"], $filename)) {

    // Insert justification request
    $stmt = $conn->prepare("
        INSERT INTO justifications (attendance_id, file_path, status)
        VALUES (:aid, :file, 'pending')
    ");

    $stmt->execute([
        ":aid" => $attendance_id,
        ":file" => $filename
    ]);

    echo "Justification submitted successfully!";
    echo "<br><a href='student_justifications.php'>Back</a>";

} else {
    echo "Error uploading file.";
}
