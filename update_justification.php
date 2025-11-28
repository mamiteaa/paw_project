<?php
require_once "db_connect.php";
$conn = connect_db();

$id = $_GET["id"];
$status = $_GET["status"];

$stmt = $conn->prepare("UPDATE justifications SET status = :st WHERE id = :id");
$stmt->execute([":st" => $status, ":id" => $id]);

echo "Updated! <a href='prof_justifications.php'>Back</a>";
