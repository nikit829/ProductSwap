<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Please log in first"]);
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT pr.id AS request_id, 
               p.product_name, 
               u.name AS requester_name, 
               u.id AS requester_id, 
               p.user_id AS owner_id,
               pr.status, 
               pr.request_date
        FROM product_requests pr
        JOIN products p ON pr.product_id = p.id
        JOIN users u ON pr.requester_id = u.id
        WHERE p.user_id = ?";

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
