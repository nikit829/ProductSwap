<?php
include 'db.php';
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = ["status" => "error", "message" => "Unknown error"];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(["status" => "error", "message" => "Invalid request"]));
}

if (!isset($_POST['request_id'], $_POST['action'])) {
    exit(json_encode(["status" => "error", "message" => "Missing parameters"]));
}

$request_id = intval($_POST['request_id']);
$action     = $_POST['action'];

if ($action !== 'accept') {
    exit(json_encode(["status" => "error", "message" => "Invalid action"]));
}

// Get product linked to request
$stmt = $conn->prepare("SELECT product_id FROM product_requests WHERE id = ?");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    exit(json_encode(["status" => "error", "message" => "Request not found"]));
}

$product_id = $data['product_id'];

// Accept request
$update1 = $conn->prepare("UPDATE product_requests SET status = 'accepted' WHERE id = ?");
$update1->bind_param("i", $request_id);
$update1->execute();
$update1->close();

// Mark product swapped
$update2 = $conn->prepare("UPDATE products SET status = 'swapped' WHERE id = ?");
$update2->bind_param("i", $product_id);
$update2->execute();
$update2->close();

echo json_encode([
    "status" => "success",
    "message" => "Request accepted and product marked as swapped"
]);

$conn->close();
