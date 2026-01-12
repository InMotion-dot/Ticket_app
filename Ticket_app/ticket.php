<?php
session_start();
$db = new PDO("sqlite:ticket_app.db");

$id = $_GET["id"] ?? null;

$stmt = $db->prepare("
    SELECT tickets.*, users.username 
    FROM tickets 
    JOIN users ON tickets.user_id = users.id
    WHERE tickets.id = ?
");
$stmt->execute([$id]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) die("Ticket not found");
?>

<!DOCTYPE html>
<html>
<head><title><?= htmlspecialchars($ticket["title"]) ?></title></head>
<body>

<a href="ticket_index.php">← Back</a>
<h1><?= htmlspecialchars($ticket["title"]) ?></h1>
<small>
    By <?= htmlspecialchars($ticket["username"]) ?> — <?= $ticket["created_at"] ?>
</small>

<p><?= nl2br(htmlspecialchars($ticket["description"])) ?></p>

</body>
</html>

