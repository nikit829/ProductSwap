<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: ../public/login.html");
  exit();
}

$user_id = $_SESSION['user_id'];

// Secure fetch
$stmt = $conn->prepare("
    SELECT product_name, category, condition_type, status, image_path 
    FROM products 
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Products | Product Swap</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Poppins, sans-serif
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #c3ecb2, #7dd3fc);
      display: flex;
      flex-direction: column;
      color: #333
    }

    header {
      background: rgba(255, 255, 255, .85);
      backdrop-filter: blur(8px);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .1)
    }

    header h1 {
      font-size: 22px;
      color: #222
    }

    nav a {
      text-decoration: none;
      color: #333;
      margin-left: 20px;
      font-weight: 500;
      transition: .3s;
      position: relative
    }

    nav a::after {
      content: "";
      position: absolute;
      bottom: -4px;
      left: 0;
      width: 0;
      height: 2px;
      background: #333;
      transition: .3s
    }

    nav a:hover::after {
      width: 100%
    }

    nav a:hover {
      color: #000
    }

    main {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center
    }

    h2 {
      font-size: 30px;
      margin-bottom: 25px;
      color: #222
    }

    .product-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      width: 100%;
      max-width: 1100px
    }

    .card {
      background: rgba(255, 255, 255, .9);
      border-radius: 15px;
      padding: 15px;
      width: 240px;
      box-shadow: 0 6px 14px rgba(0, 0, 0, .1);
      text-align: center;
      transition: .3s
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, .15)
    }

    .card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 12px;
      background: #f0f0f0
    }

    .card h3 {
      font-size: 18px;
      color: #111;
      margin-bottom: 8px
    }

    .card p {
      font-size: 14px;
      color: #444;
      margin-bottom: 4px
    }

    footer {
      text-align: center;
      padding: 15px;
      font-size: 14px;
      color: #555
    }
  </style>

</head>

<body>

  <header>
    <h1>♻️ Product Swap</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="../public/add_product.html">Add Product</a>
      <a href="../public/view_products.html">View Products</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <h2>My Products</h2>

    <div class="product-container">

      <?php if ($result->num_rows > 0): ?>
        <?php while ($p = $result->fetch_assoc()):
          $img = str_replace('../', '', $p['image_path']);
          if (!file_exists("../" . $img)) $img = "public/placeholder.jpg";
        ?>
          <div class="card">
            <img src="../<?php echo htmlspecialchars($img); ?>" alt="">
            <h3><?php echo htmlspecialchars($p['product_name']); ?></h3>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($p['category']); ?></p>
            <p><strong>Condition:</strong> <?php echo htmlspecialchars($p['condition_type']); ?></p>
            <p><strong>Status:</strong>
              <span style="color:<?php echo ($p['status'] === 'swapped') ? 'green' : 'orange'; ?>;">
                <?php echo htmlspecialchars($p['status']); ?>
              </span>
            </p>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>You haven't posted any products yet.</p>
      <?php endif; ?>

    </div>
  </main>

  <footer>
    © 2025 Product Swap | Built by Nikit Singh
  </footer>

</body>

</html>

<?php
$stmt->close();
$conn->close();
?>