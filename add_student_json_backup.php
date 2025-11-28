<?php
// When the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = trim($_POST["student_id"]);
    $name = trim($_POST["name"]);
    $group = trim($_POST["group"]);

    // Validation
    $errors = [];

    if (!ctype_digit($student_id)) {
        $errors[] = "Student ID must contain numbers only.";
    }
    if ($name === "") {
        $errors[] = "Name is required.";
    }
    if ($group === "") {
        $errors[] = "Group is required.";
    }

    if (empty($errors)) {

        // If JSON file doesn't exist → start with empty array
        $students = file_exists("students.json")
            ? json_decode(file_get_contents("students.json"), true)
            : [];

        // Add new student
        $students[] = [
            "student_id" => $student_id,
            "name" => $name,
            "group" => $group
        ];

        // Save JSON file
        file_put_contents("students.json", json_encode($students, JSON_PRETTY_PRINT));

        echo "<p style='color: green;'>Student added successfully!</p>";
    } else {
        foreach ($errors as $e) {
            echo "<p style='color: red;'>$e</p>";
        }
    }
}
?>

<form method="POST">
    <label>Student ID:</label><br>
    <input type="text" name="student_id"><br><br>

    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Group:</label><br>
    <input type="text" name="group"><br><br>

    <button type="submit">Add Student</button>
</form>
