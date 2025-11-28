<?php
require_once "db_connect.php";
session_start();

$conn = connect_db();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
   

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username = :u LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":u" => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    


    if ($user) {
    // cleanse DB value (remove whitespace/newlines) and compute input hash
    $dbHash = trim($user['password']);
    $inputHash = hash('sha256', $password);

    // use hash_equals to avoid timing issues
    if (hash_equals($dbHash, $inputHash)) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["name"] = $user["full_name"];

        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } elseif ($user["role"] === "professor") {
            header("Location: prof_home.php");
        } else {
            header("Location: student_home.php");
        }
        exit;
    } else {
        $message = "<p style='color:red;'>Invalid username or password</p>";
    }
} else {
    $message = "<p style='color:red;'>Invalid username or password</p>";
}

}
?>

<h2>Login</h2>

<?= $message ?>

<form method="POST">
    <label>Username:</label><br>
    <input name="username" type="text"><br><br>

    <label>Password:</label><br>
    <input name="password" type="password"><br><br>

    <button type="submit">Login</button>
</form>
