<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();
?>

<h1>Admin Dashboard</h1>

<!-- ---------------- USERS & GROUPS ---------------- -->
<h2>Users & Groups</h2>
<ul>
    <li><a href="list_students.php">List Students</a></li>
    <li><a href="add_student.php">Add Student</a></li>
    <li><a href="list_courses.php">List Courses</a></li>
    <li><a href="add_course.php">Add Course</a></li>

    <!-- FIXED: this now goes to the new form -->
    <li><a href="assign_student_form.php">Assign Student to Group</a></li>
</ul>


<!-- ---------------- SESSIONS ---------------- -->
<h2>Sessions & Attendance</h2>
<ul>
    <li><a href="create_session_form.php">Create Session</a></li>

    <li>
        <!-- FIXED: proper closing session with input -->
        <form action="close_session.php" method="GET">
            <label>Close Session (enter ID):</label>
            <input type="number" name="session_id" required>
            <button type="submit">Close</button>
        </form>
    </li>

    <li><a href="sessions_list.php">View All Sessions</a></li>
</ul>


<!-- ---------------- JUSTIFICATIONS ---------------- -->
<h2>Justifications</h2>
<ul>
    <li><a href="prof_justifications.php">Manage Justifications (Professor View)</a></li>
    <li><a href="student_justifications.php">Student Justifications (Student View)</a></li>
</ul>


<!-- ---------------- UTILITIES ---------------- -->
<h2>Utilities</h2>
<ul>
    <li>
        <!-- FIXED: proper session id input -->
        <form action="report_attendance.php" method="GET">
            <label>View Attendance JSON (enter Session ID):</label>
            <input type="number" name="session_id" required>
            <button type="submit">View</button>
        </form>
    </li>
</ul>

<br>
<a href="logout.php">Logout</a>
