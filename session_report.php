<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

if (!isset($_GET["session_id"])) {
    die("Missing session ID");
}

$session_id = $_GET["session_id"];

// Fetch session details
$stmt = $conn->prepare("
    SELECT s.*, c.course_name, g.group_name
    FROM sessions s
    JOIN courses c ON s.course_id = c.id
    JOIN `groups` g ON s.group_id = g.id
    WHERE s.id = :id
");
$stmt->execute([":id" => $session_id]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    die("Session not found");
}

// Fetch attendance list
$stmt2 = $conn->prepare("
    SELECT 
        u.full_name,
        a.status AS attendance_status,
        j.status AS justification_status
    FROM attendance a
    JOIN users u ON a.student_id = u.id
    LEFT JOIN justifications j 
        ON j.student_id = a.student_id 
        AND j.session_id = a.session_id
    WHERE a.session_id = :sid
");


$stmt2->execute([":sid" => $session_id]);
$students = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Attendance Report</h1>

<h3>Session Information:</h3>
<ul>
    <li><strong>Course:</strong> <?= $session["course_name"] ?></li>
    <li><strong>Group:</strong> <?= $session["group_name"] ?></li>
    <li><strong>Date:</strong> <?= $session["date"] ?></li>
    <li><strong>Status:</strong> <?= $session["status"] ?></li>
</ul>

<h3>Student Attendance:</h3>

<table border="1" cellpadding="6">
<tr>
    <th>Student</th>
    <th>Status</th>
    <th>Justification</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s["full_name"]; ?></td>
    <td><?= $s["attendance_status"] === "present" ? "✔ Present" : "✖ Absent"; ?></td>
    <td>
        <?php 
        if ($s["attendance_status"] === "present") {
            echo "-";
        } else {
            if ($s["justification_status"] === "approved") {
                echo "✔ Approved";
            } elseif ($s["justification_status"] === "pending") {
                echo "⏳ Pending";
            } elseif ($s["justification_status"] === "rejected") {
                echo "❌ Rejected";
            } else {
                echo "No justification";
            }
        }
        ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

<br>
<a href="sessions_list.php">⬅ Back to Sessions</a>
