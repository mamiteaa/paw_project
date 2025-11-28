<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

$session_id = $_GET['session_id'] ?? null;

if (!$session_id) {
    die("Missing session ID");
}

// Get session info
$stmt = $conn->prepare("
    SELECT s.*, g.group_name, c.course_name 
    FROM sessions s
    JOIN `groups` g ON s.group_id = g.id
    JOIN courses c ON s.course_id = c.id
    WHERE s.id = :id
");
$stmt->execute([":id" => $session_id]);
$session = $stmt->fetch();

if (!$session) {
    die("Session not found");
}

$group_id = $session["group_id"];

// Get students in this group
$studentsStmt = $conn->prepare("
    SELECT u.id, u.full_name
    FROM group_students gs
    JOIN users u ON gs.student_id = u.id
    WHERE gs.group_id = :gid
");
$studentsStmt->execute([":gid" => $group_id]);
$students = $studentsStmt->fetchAll(PDO::FETCH_ASSOC);

// Get existing attendance for this session
$attStmt = $conn->prepare("
    SELECT student_id, status 
    FROM attendance 
    WHERE session_id = :sid
");
$attStmt->execute([":sid" => $session_id]);

$attendance = [];
foreach ($attStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $attendance[$row["student_id"]] = $row["status"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Take Attendance</title>
</head>
<body>

<h2>
    Attendance for <?= htmlspecialchars($session["course_name"]) ?>
    (Group: <?= htmlspecialchars($session["group_name"]) ?>)
</h2>
<p><b>Session ID:</b> <?= $session_id ?> — <b>Date:</b> <?= $session["date"] ?></p>

<form action="save_attendance.php" method="POST">
    <input type="hidden" name="session_id" value="<?= $session_id ?>">

    <table border="1" cellpadding="10">
        <tr>
            <th>Student</th>
            <th>Present</th>
            <th>Absent</th>
        </tr>

        <?php foreach ($students as $st): 
            $sid = $st["id"];
            $saved = $attendance[$sid] ?? "absent"; // default is absent
        ?>
        <tr>
            <td><?= htmlspecialchars($st["full_name"]) ?></td>

            <td>
                <input type="radio"
                       name="status[<?= $sid ?>]" 
                       value="present"
                       <?= $saved === "present" ? "checked" : "" ?>>
            </td>

            <td>
                <input type="radio"
                       name="status[<?= $sid ?>]" 
                       value="absent"
                       <?= $saved === "absent" ? "checked" : "" ?>>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <br>
    <button type="submit">Save Attendance</button>
</form>

<br>
<a href="sessions_list.php">⬅ Back</a>

</body>
</html>
