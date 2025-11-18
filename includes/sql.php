<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php"; 

// create database
$sql = "CREATE DATABASE IF NOT EXISTS product_swap_db";
if ($conn->query($sql) === TRUE) {
    echo "Database 'product_swap_db' created or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}
$conn->select_db("product_swap_db");

//users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_users)) {
    echo "Table 'users' ready.<br>";
} else {
    echo "Error creating 'users' table: " . $conn->error . "<br>";
}

// products table 
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    condition_type ENUM('New', 'Used') DEFAULT 'Used',
    image_path VARCHAR(255),
    status ENUM('available', 'swapped', 'removed') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql_products)) {
    echo "Table 'products' ready.<br>";
} else {
    echo "Error creating 'products' table: " . $conn->error . "<br>";
}

// product_requests table
$sql_requests = "CREATE TABLE IF NOT EXISTS product_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    requester_id INT NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql_requests)) {
    echo "Table 'product_requests' ready.<br>";
} else {
    echo "Error creating 'product_requests' table: " . $conn->error . "<br>";
}

//  messages 
$sql_messages = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
)";
if ($conn->query($sql_messages)) {
    echo "Table 'messages' ready.<br>";
} else {
    echo "Error creating 'messages' table: " . $conn->error . "<br>";
}

echo "<br>Setup complete! You can now use your Product Swap platform with messaging.";

$conn->close();
?>
