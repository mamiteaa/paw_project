<?php
require_once "db_connect.php";

$conn = connect_db();
if (!$conn) {
    die("<p style='color:red;'>Database connection failed.</p>");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"]);
    $matricule = trim($_POST["matricule"]);
    $group_id = trim($_POST["group_id"]);

    // Validation
    if ($fullname === "" || $matricule === "" || $group_id === "") {
        $message = "<p style='color:red;'>All fields are required.</p>";
    } else {
        // Insert into database
        $sql = "INSERT INTO students (fullname, matricule, group_id)
                VALUES (:fullname, :matricule, :group_id)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ":fullname" => $fullname,
            ":matricule" => $matricule,
            ":group_id" => $group_id
        ]);

        $message = "<p style='color:green;'>Student added successfully!</p>";
    }
}
?>

<h2>Add Student</h2>

<?= $message ?>

<form method="POST">
    <label>Full Name:</label><br>
    <input type="text" name="fullname"><br><br>

    <label>Matricule:</label><br>
    <input type="text" name="matricule"><br><br>

    <label>Group ID:</label><br>
    <input type="text" name="group_id"><br><br>

    <button type="submit">Add Student</button>
</form>
