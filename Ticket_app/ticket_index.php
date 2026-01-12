<?php
session_start();
$db = new PDO("sqlite:ticket_app.db");

$tickets = $db->query("
    SELECT tickets.*, users.username 
    FROM tickets
    JOIN users ON tickets.user_id = users.id
    ORDER BY tickets.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create a Ticket</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<?php include("include/ticket_header.php"); ?>
<?php include("include/ticket_menu.php"); ?>
<div class="row">
    <div class="main">
        <h2>Home</h2>
        <?php if (!empty($_SESSION["user_id"])): ?>
            <p>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>! 
            <a href="ticket_logout.php">Logout</a></p>
        <?php else: ?>
            <p><a href="ticket_login.php">Login</a> or <a href="ticket_register.php">Register</a></p>
        <?php endif; ?>

        <hr>
		<h2>All Tickets</h2>
        <?php foreach ($tickets as $ticket): ?>
            <h2><a href="ticket.php?id=<?= $ticket['id'] ?>">
                <?= htmlspecialchars($ticket['title']) ?>
            </a></h2>
            
            <small>
                By <?= htmlspecialchars($ticket['username']) ?> -
                <?= $ticket['created_at'] ?>
            </small>

            <p><?= nl2br(substr($ticket['description'], 0, 150)) ?>...</p>
            <hr>
        <?php endforeach; ?>

        <br>
    </div>
</div>

<?php include("include/ticket_footer.php"); ?>

</body>
</html>




