<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$title = trim($_POST["title"] ?? "");

if ($title === "") {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("INSERT INTO tasks (title) VALUES (?)");

if (!$stmt) {
    die("Could not prepare database query.");
}

$stmt->bind_param("s", $title);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>
