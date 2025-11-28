<?php
// Show PHP errors while we test (remove these lines after it's working)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION["role"])) {
    die("Access denied - not logged in");
}

// Only professor or admin can close sessions
if (!in_array($_SESSION["role"], ['professor','admin'])) {
    die("Access denied - insufficient permissions");
}

require_once "db_connect.php";
$conn = connect_db();

// Accept either GET or POST session_id
$session_id = $_GET['session_id'] ?? $_POST['session_id'] ?? null;
if (!$session_id) {
    die("Missing session ID");
}

$session_id = intval($session_id);

try {
    // Check session exists and is open
    $check = $conn->prepare("SELECT id, status FROM sessions WHERE id = :id LIMIT 1");
    $check->execute([":id" => $session_id]);
    $s = $check->fetch(PDO::FETCH_ASSOC);

    if (!$s) {
        die("Session not found (id={$session_id})");
    }

    if ($s['status'] === 'closed') {
        echo "<p>Session #{$session_id} is already closed.</p>";
        echo "<p><a href='sessions_list.php'>Back to sessions</a></p>";
        exit;
    }

    // Update to closed
    $upd = $conn->prepare("UPDATE sessions SET status = 'closed' WHERE id = :id");
    $upd->execute([":id" => $session_id]);

    echo "<h2>Session #{$session_id} closed successfully.</h2>";
    echo "<p><a href='sessions_list.php'>Back to sessions</a></p>";

} catch (PDOException $e) {
    // Show useful message for debugging
    echo "<h3>Database error:</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p><a href='sessions_list.php'>Back</a></p>";
    exit;
}
