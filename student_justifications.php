<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

$student_id = $_SESSION["user_id"];

// Get the student's group
$stmt = $conn->prepare("SELECT group_id FROM group_students WHERE student_id = :sid LIMIT 1");
$stmt->execute([":sid" => $student_id]);
$group = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$group) {
    die("You are not assigned to any group.");
}

// Fetch absences
$sql = "
SELECT 
    a.id AS attendance_id,
    s.date,
    c.course_name,
    a.status,
    j.status AS just_status,
    j.file_path
FROM attendance a
JOIN sessions s ON a.session_id = s.id
JOIN courses c ON s.course_id = c.id
LEFT JOIN justifications j ON j.attendance_id = a.id
WHERE a.student_id = :sid AND a.status = 'absent'
ORDER BY s.date DESC
";

$stmt2 = $conn->prepare($sql);
$stmt2->execute([":sid" => $student_id]);
$absences = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>My Absences & Justifications</h2>

<table border="1" cellpadding="6">
<tr>
    <th>Date</th>
    <th>Course</th>
    <th>Status</th>
    <th>Justification</th>
</tr>

<?php foreach ($absences as $a): ?>
<tr>
    <td><?= $a["date"] ?></td>
    <td><?= $a["course_name"] ?></td>
    <td>Absent</td>
    <td>
        <?php if ($a["just_status"] === "pending"): ?>
            ⏳ Pending
        <?php elseif ($a["just_status"] === "approved"): ?>
            ✔ Approved
        <?php elseif ($a["just_status"] === "rejected"): ?>
            ❌ Rejected
        <?php else: ?>
            <!-- No justification yet -->
            <form method="POST" action="submit_justification.php" enctype="multipart/form-data">
                <input type="hidden" name="attendance_id" value="<?= $a['attendance_id'] ?>">
                <input type="file" name="just_file" required>
                <button type="submit">Submit</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>

<br>
<a href="student_home.php">⬅ Back to Dashboard</a>
