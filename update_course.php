<?php
require_once "db_connect.php";
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    die("Access denied");
}

$conn = connect_db();

if (!isset($_GET["id"])) {
    die("No course ID provided.");
}

$id = $_GET["id"];
$message = "";

// Get course info
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = :id");
$stmt->execute([":id" => $id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["course_code"]);
    $name = trim($_POST["course_name"]);

    $update = $conn->prepare("UPDATE courses SET course_code = :c, course_name = :n WHERE id = :id");
    $update->execute([":c" => $code, ":n" => $name, ":id" => $id]);

    $message = "<p style='color:green;'>Course updated!</p>";
}
?>

<h2>Edit Course</h2>

<?= $message ?>

<form method="POST">
    <label>Course Code:</label><br>
    <input type="text" name="course_code" value="<?= $course['course_code'] ?>"><br><br>

    <label>Course Name:</label><br>
    <input type="text" name="course_name" value="<?= $course['course_name'] ?>"><br><br>

    <button type="submit">Update Course</button>
</form>
