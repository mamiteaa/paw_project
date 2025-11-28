<?php
require_once "db_connect.php";
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    die("Access denied");
}

if (!isset($_GET["id"])) {
    die("No course ID.");
}

$id = $_GET["id"];

$conn = connect_db();
$stmt = $conn->prepare("DELETE FROM courses WHERE id = :id");
$stmt->execute([":id" => $id]);

echo "<p style='color:green;'>Course deleted!</p>";
echo "<a href='list_courses.php'>Back</a>";
