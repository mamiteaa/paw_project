<?php
require_once "db_connect.php";
$conn = connect_db();

// Get students
$students = $conn->query("SELECT id, full_name FROM users WHERE role='student'")->fetchAll();

// Get groups
$groups = $conn->query("SELECT id, group_name FROM `groups`")->fetchAll();
?>

<h2>Assign Student to Group</h2>

<form action="add_student_to_group.php" method="POST">

    <label>Select Student:</label><br>
    <select name="student_id" required>
        <option value="">-- Choose --</option>
        <?php foreach ($students as $s): ?>
            <option value="<?= $s['id'] ?>"><?= $s['full_name'] ?></option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Select Group:</label><br>
    <select name="group_id" required>
        <option value="">-- Choose --</option>
        <?php foreach ($groups as $g): ?>
            <option value="<?= $g['id'] ?>"><?= $g['group_name'] ?></option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit">Assign</button>
</form>
