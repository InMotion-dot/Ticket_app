<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">
    <a href="ticket_index.php" class="active">Home</a>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="new_ticket.php">Create a Ticket</a>
        <a href="export.php" class="active">Export</a>
        <a href="ticket_logout.php">logout</a>
    <?php endif; ?>

</div>


