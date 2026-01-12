<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ticket_login.php");
    exit();
}

$db = new PDO("sqlite:ticket_app.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$title = trim($_POST["title"]);
$description = trim($_POST["description"]);

$stmt = $db->prepare("INSERT INTO tickets (user_id, title, description) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION["user_id"], $title, $description]);

header("Location: ticket_index.php");
exit();

