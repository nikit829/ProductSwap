<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$name     = $_POST['name'];
$email    = $_POST['email'];
$password = $_POST['password'];

// Check if email exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>
            alert('Email already registered!');
            window.location.href='../public/register.html';
          </script>";
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("
    INSERT INTO users (name, email, password) 
    VALUES (?, ?, ?)
");
$stmt->bind_param("sss", $name, $email, $hashed);

if ($stmt->execute()) {
    echo "<script>
            alert('Registration successful!');
            window.location.href='../public/login.html';
          </script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
