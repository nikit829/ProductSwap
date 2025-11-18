<?php
$conn = new mysqli("localhost", "root", "","product_swap_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
