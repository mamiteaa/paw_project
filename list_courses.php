<?php
require_once "db_connect.php";
session_start();

// Only admin + professors can see courses
if (!isset($_SESSION["role"]) || !in_array($_SESSION["role"], ["admin","professor"])) {
    die("Access denied");
}

$conn = connect_db();
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Course List</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Code</th>
        <th>Name</th>
    </tr>

    <?php foreach ($courses as $c): ?>
   <tr>
    <td><?= $c["id"] ?></td>
    <td><?= $c["course_code"] ?></td>
    <td><?= $c["course_name"] ?></td>
    <td>
        <a href="update_course.php?id=<?= $c['id'] ?>">Edit</a> |
        <a href="delete_course.php?id=<?= $c['id'] ?>" onclick="return confirm('Delete this course?');">Delete</a>
    </td>
</tr>

    </tr>
    <?php endforeach; ?>
</table>

