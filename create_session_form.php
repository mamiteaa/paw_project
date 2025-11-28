<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

// Get logged-in professor ID
$prof_id = $_SESSION["user_id"];

// Get courses
$courses = $conn->query("SELECT id, course_name FROM courses ORDER BY id ASC")->fetchAll();

// Get groups
$groups = $conn->query("SELECT id, group_name FROM `groups` ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Create Session</title></head>
<body>

<h2>Create Attendance Session</h2>

<form action="create_session.php" method="POST">

    <label>Course:</label><br>
    <select name="course_id" required>
        <option value="">-- select --</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['course_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Group:</label><br>
    <select name="group_id" required>
        <option value="">-- select --</option>
        <?php foreach ($groups as $g): ?>
            <option value="<?= $g['id'] ?>"><?= $g['group_name'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <!-- professor auto -->
    <input type="hidden" name="professor_id" value="<?= $prof_id ?>">

    <button type="submit">Create Session</button>
</form>

<br>
<a href="prof_home.php">⬅ Back</a>

</body>
</html>

