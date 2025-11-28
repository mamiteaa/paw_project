<?php
session_start();

// Only allow students
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

require_once "db_connect.php";
$conn = connect_db();

// Fetch student's group
$sql = "SELECT g.group_name
        FROM group_students gs
        JOIN `groups` g ON gs.group_id = g.id
        WHERE gs.student_id = :sid LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([":sid" => $_SESSION["user_id"]]);
$group = $stmt->fetch(PDO::FETCH_ASSOC);

$group_name = $group ? $group["group_name"] : "No group assigned";

// Fetch student's courses (via sessions)
$sql2 = "SELECT DISTINCT c.course_name
         FROM sessions s
         JOIN courses c ON s.course_id = c.id
         WHERE s.group_id = (
             SELECT group_id FROM group_students WHERE student_id = :sid LIMIT 1
         )";

$stmt2 = $conn->prepare($sql2);
$stmt2->execute([":sid" => $_SESSION["user_id"]]);
$courses = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Home</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION["name"]; ?> (Student)</h2>

<p><b>Your group:</b> <?php echo $group_name; ?></p>

<h3>Your Courses:</h3>
<ul>
    <?php 
    if ($courses) {
        foreach ($courses as $course) {
            echo "<li>" . htmlspecialchars($course["course_name"]) . "</li>";
        }
    } else {
        echo "<li>No courses found</li>";
    }
    ?>
</ul>

<hr>

<a href="student_attendance.php">📋 View Attendance</a><br><br>
<a href="logout.php">🚪 Logout</a>

</body>
</html>
