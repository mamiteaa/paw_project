<?php
require_once "db_connect.php";
$conn = connect_db();
// Display delete success message
if (isset($_GET["deleted"])) {
    echo "<p style='color:green;'>Student deleted successfully!</p>";
}


if (!$conn) {
    die("<p style='color:red;'>Database connection failed.</p>");
}

// 1. Check if an ID is provided in the URL
if (!isset($_GET["id"])) {
    die("<p style='color:red;'>No student selected to delete.</p>");
}

$id = $_GET["id"];

// 2. Delete the student
$sql = "DELETE FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([":id" => $id]);

// 3. Redirect back to list with a message
header("Location: list_students.php?deleted=1");
exit;
