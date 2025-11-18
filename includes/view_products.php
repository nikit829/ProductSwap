<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    exit("<p>Please log in to view products.</p>");
}

$current_user = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT * FROM products 
    WHERE status = 'available' AND user_id != ?
");
$stmt->bind_param("i", $current_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("<p>No products available right now.</p>");
}

while ($row = $result->fetch_assoc()) {

    // Fix image path
    $imageURL = "http://localhost/ProductSwap/" . str_replace('../', '', $row['image_path']);

    echo "
        <div class='product-card'>
            <img src='".htmlspecialchars($imageURL)."' 
                 alt='".htmlspecialchars($row['product_name'])."' width='200'>

            <h3>".htmlspecialchars($row['product_name'])."</h3>
            <p><strong>Category:</strong> ".htmlspecialchars($row['category'])."</p>
            <p>".htmlspecialchars($row['description'])."</p>
            <p><strong>Condition:</strong> ".htmlspecialchars($row['condition_type'])."</p>

            <form action='../includes/request_product.php' method='POST'>
                <input type='hidden' name='product_id' value='".intval($row['id'])."'>
                <button type='submit'>Request / Claim</button>
            </form>
        </div>
    ";
}

$stmt->close();
$conn->close();
?>
