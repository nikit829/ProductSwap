<?php
include "db.php";

$sender_id   = intval($_POST['sender_id']);
$receiver_id = intval($_POST['receiver_id']);
$message     = trim($_POST['message']);

if ($message === "") exit;

$stmt = $conn->prepare("
    INSERT INTO messages (sender_id, receiver_id, message)
    VALUES (?, ?, ?)
");
$stmt->bind_param("iis", $sender_id, $receiver_id, $message);
$stmt->execute();

echo json_encode(["success" => true]);

$stmt->close();
$conn->close();
?>
