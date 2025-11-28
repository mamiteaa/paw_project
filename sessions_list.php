<?php
require_once "db_connect.php";

$conn = connect_db();

// Get all sessions with course + group + professor info
$sql = "
SELECT sessions.id, sessions.date, sessions.status,
       courses.course_name,
       `groups`.group_name,
       users.full_name AS professor
FROM sessions
JOIN courses ON sessions.course_id = courses.id
JOIN `groups` ON sessions.group_id = `groups`.id
JOIN users ON sessions.professor_id = users.id
ORDER BY sessions.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sessions List</title>
</head>
<body>

<h2>All Sessions</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Course</th>
        <th>Group</th>
        <th>Professor</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($sessions as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['course_name']) ?></td>
        <td><?= htmlspecialchars($row['group_name']) ?></td>
        <td><?= htmlspecialchars($row['professor']) ?></td>
        <td><?= $row['date'] ?></td>
        <td><?= $row['status'] ?></td>

        <td>
            <a href="take_attendance.php?session_id=<?= $row['id'] ?>">Take Attendance</a> |
            <a href="session_report.php?session_id=<?= $row['id'] ?>">View Report</a> |
            
            <?php if ($row['status'] === "open"): ?>
                <a href="close_session.php?session_id=<?= $row['id'] ?>">Close Session</a>
            <?php else: ?>
                <span>Closed</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
