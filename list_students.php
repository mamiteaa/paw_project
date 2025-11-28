<?php
require_once "db_connect.php";

$conn = connect_db();

if (!$conn) {
    die("<p style='color:red;'>Database connection failed.</p>");
}

// Fetch all students from the database
$sql = "SELECT * FROM students ORDER BY id DESC";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>List of Students</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Matricule</th>
        <th>Group</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s["id"] ?></td>
        <td><?= htmlspecialchars($s["fullname"]) ?></td>
        <td><?= htmlspecialchars($s["matricule"]) ?></td>
        <td><?= htmlspecialchars($s["group_id"]) ?></td>

        <td>
            <!-- Update link -->
            <a href="update_student.php?id=<?= $s['id'] ?>">Update</a>

            &nbsp; | &nbsp; 

            <!-- Delete link -->
            <a href="delete_student.php?id=<?= $s['id'] ?>"
               onclick="return confirm('Are you sure you want to delete this student?');">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="add_student.php">➕ Add New Student</a>
