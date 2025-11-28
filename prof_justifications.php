<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "professor") {
    die("Access denied");
}

require_once "db_connect.php";
$conn = connect_db();

$prof_id = $_SESSION["user_id"];

// Fetch all justifications for sessions belonging to THIS professor
$sql = "
SELECT 
    j.id AS just_id,
    u.full_name AS student_name,
    c.course_name,
    s.date,
    j.file_path,
    j.status
FROM justifications j
JOIN sessions s 
    ON j.session_id = s.id
JOIN courses c 
    ON s.course_id = c.id
JOIN users u 
    ON j.student_id = u.id
WHERE s.professor_id = :pid
ORDER BY j.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute([":pid" => $prof_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manage Justifications</h2>

<table border="1" cellpadding="6">
<tr>
    <th>Student</th>
    <th>Course</th>
    <th>Date</th>
    <th>File</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach ($requests as $r): ?>
<tr>
    <td><?= $r["student_name"] ?></td>
    <td><?= $r["course_name"] ?></td>
    <td><?= $r["date"] ?></td>
    <td>
        <?php if ($r["file_path"]): ?>
            <a href="<?= $r["file_path"] ?>" target="_blank">View</a>
        <?php else: ?>
            No File
        <?php endif; ?>
    </td>
    <td><?= $r["status"] ?></td>

    <td>
        <?php if ($r["status"] === "pending"): ?>
            <a href="update_justification.php?id=<?= $r['just_id'] ?>&status=approved">Approve</a> |
            <a href="update_justification.php?id=<?= $r['just_id'] ?>&status=rejected">Reject</a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>

<br>
<a href="prof_home.php">⬅ Back</a>

