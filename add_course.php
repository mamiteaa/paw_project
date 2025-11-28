<?php
require_once "db_connect.php";
session_start();

// Only admin can add courses
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    die("Access denied");
}

$conn = connect_db();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["course_code"]);
    $name = trim($_POST["course_name"]);

    if ($code === "" || $name === "") {
        $message = "<p style='color:red;'>All fields required.</p>";
    } else {
        $sql = "INSERT INTO courses (course_code, course_name) VALUES (:c, :n)";
        $stmt = $conn->prepare($sql);

        try {
            $stmt->execute([":c" => $code, ":n" => $name]);
            $message = "<p style='color:green;'>Course added successfully!</p>";
        } catch (PDOException $e) {
            $message = "<p style='color:red;'>Error: course code already exists.</p>";
        }
    }
}
?>

<h2>Add Course</h2>

<?= $message ?>

<form method="POST">
    <label>Course Code:</label><br>
    <input type="text" name="course_code"><br><br>

    <label>Course Name:</label><br>
    <input type="text" name="course_name"><br><br>

    <button type="submit">Add Course</button>
</form>
