<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    exit("<script>alert('Please log in first!'); window.location.href='../public/login.html';</script>");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['product_id'])) {

    $product_id  = intval($_POST['product_id']);
    $requester_id = $_SESSION['user_id'];

    // Already requested?
    $check = $conn->prepare("
        SELECT id FROM product_requests 
        WHERE product_id = ? AND requester_id = ?
    ");
    $check->bind_param("ii", $product_id, $requester_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        exit("<script>alert('You already requested this product.'); window.history.back();</script>");
    }

    // Insert new request
    $stmt = $conn->prepare("
        INSERT INTO product_requests (product_id, requester_id, status)
        VALUES (?, ?, 'pending')
    ");
    $stmt->bind_param("ii", $product_id, $requester_id);

    if ($stmt->execute()) {
        echo "<script>alert('Request sent successfully!'); window.location.href='../public/view_products.html';</script>";
    } else {
        echo "<script>alert('Error sending request.'); window.history.back();</script>";
    }

    $stmt->close();
    $check->close();
}

$conn->close();
?>
