<?php
session_start();
if(!isset($_SESSION['user_id'])) exit;

$db = new PDO('mysql:host=mariadb;dbname=Users;charset=utf8', 'pma', '12345');

// Load last 50 public messages
$stmt = $db->prepare("
    SELECT m.*, u.username AS sender_name 
    FROM messages m 
    LEFT JOIN users u ON m.user_id = u.id 
    WHERE m.recipient_id IS NULL
    ORDER BY m.created_at ASC
    LIMIT 50
");
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($messages as $msg){
    echo "<div><b>".htmlspecialchars($msg['sender_name'])."</b>: ".htmlspecialchars($msg['message'])."</div>";
}
