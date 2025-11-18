<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT sr.id AS request_id, 
               p.product_name, 
               u.name AS owner_name, 
               u.id AS owner_id, 
               sr.requester_id,
               sr.status, 
               sr.request_date
        FROM product_requests sr
        JOIN products p ON sr.product_id = p.id
        JOIN users u ON p.user_id = u.id
        WHERE sr.requester_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    $row['current_user'] = $user_id;
    $requests[] = $row;
}

header('Content-Type: application/json');
echo json_encode($requests);

$stmt->close();
$conn->close();
?>
