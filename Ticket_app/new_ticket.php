
<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ticket_login.php");
    exit();
}
$db = new PDO("sqlite:ticket_app.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $stmt = $db->prepare("INSERT INTO posts (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION["user_id"], $title, $description]);

    header("Location: ticket_index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head><title>New Ticket</title></head>
<body>

<h2>Create New Ticket</h2>

<form action="save_ticket.php" method="post">
    Title:<br>
    <input type="text" name="title" required><br><br>

    Description:<br>
    <textarea name="description" rows="10" cols="50" required></textarea><br><br>

    <button type="submit">Publish</button>
</form>

</body>
</html>

