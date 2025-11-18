<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id      = $_SESSION['user_id'];
    $product_name = $_POST['product_name'];
    $description  = $_POST['description'];
    $category     = $_POST['category'];
    $condition    = $_POST['condition_type'];
    $eco_points   = $_POST['eco_points'] ?? 0;
    $image        = $_FILES['image'];

    if (!$image['name']) {
        echo "<script>alert('Please upload an image.');</script>";
        exit;
    }

    $dir = "../uploads/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $ext      = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Invalid file type.');</script>";
        exit;
    }

    $file_path = $dir . uniqid() . "_" . basename($image['name']);

    if (!move_uploaded_file($image['tmp_name'], $file_path)) {
        echo "<script>alert('Error uploading file.');</script>";
        exit;
    }

    $sql = "INSERT INTO products (user_id, product_name, description, category, condition_type, image_path, eco_points)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssi", $user_id, $product_name, $description, $category, $condition, $file_path, $eco_points);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location.href='../includes/dashboard.php';</script>";
    } else {
        echo "<script>alert('Database error.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
