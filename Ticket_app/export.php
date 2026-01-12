<?php

$pdo = new PDO("sqlite:ticket_app.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=tickets.csv");

$file = fopen("php://output", "w");


fputcsv($file, ["ID", "Title", "Description"]);

$stmt = $pdo->query("SELECT id, title, description FROM tickets");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($file, $row);
}

fclose($file);
exit;
