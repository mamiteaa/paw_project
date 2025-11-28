<?php
require_once "db_connect.php";
$conn = connect_db();

if (!$conn) {
    die("<p style='color:red;'>Database connection failed.</p>");
}

// 1. Check if "id" exists in URL
if (!isset($_GET["id"])) {
    die("<p style='color:red;'>No student selected.</p>");
}

$id = $_GET["id"];

// 2. Fetch the selected student
$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([":id" => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("<p style='color:red;'>Student not found.</p>");
}

$message = "";

// 3. When the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"]);
    $matricule = trim($_POST["matricule"]);
    $group_id = trim($_POST["group_id"]);

    if ($fullname === "" || $matricule === "" || $group_id === "") {
        $message = "<p style='color:red;'>All fields are required.</p>";
    } else {

        // 4. Update the student's record
        $update_sql = "UPDATE students
                       SET fullname = :fullname,
                           matricule = :matricule,
                           group_id = :group_id
                       WHERE id = :id";

        $stmt = $conn->prepare($update_sql);

        $stmt->execute([
            ":fullname" => $fullname,
            ":matricule" => $matricule,
            ":group_id" => $group_id,
            ":id" => $id
        ]);

        $message = "<p style='color:green;'>Student updated successfully!</p>";

        // Reload updated data
        $stmt = $conn->prepare($sql);
        $stmt->execute([":id" => $id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<h2>Update Student</h2>

<?= $message ?>

<form method="POST">
    <label>Full Name:</label><br>
    <input type="text" name="fullname" value="<?= htmlspecialchars($student['fullname']) ?>"><br><br>

    <label>Matricule:</label><br>
    <input type="text" name="matricule" value="<?= htmlspecialchars($student['matricule']) ?>"><br><br>

    <label>Group ID:</label><br>
    <input type="text" name="group_id" value="<?= htmlspecialchars($student['group_id']) ?>"><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="list_students.php">⬅ Back to List</a>
