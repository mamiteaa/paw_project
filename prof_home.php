<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}
echo "<h1>Welcome Professor, ".$_SESSION["name"]."</h1>";
?>

<a href="create_session_form.php">➕ Create Attendance Session</a><br><br>

<a href="sessions_list.php">📋 View My Sessions</a><br><br>

<a href="prof_justifications.php">📄 Manage Justifications</a><br><br>

<a href="logout.php">🚪 Logout</a>
