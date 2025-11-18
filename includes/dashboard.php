<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../public/login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard | Product Swap</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #dbeafe, #f3e8ff, #e0f7fa);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      display: flex;
      flex-direction: column;
      color: #222;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    header {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      position: relative;
      z-index: 100;
    }

    header h1 {
      font-size: 22px;
      color: #333;
      letter-spacing: 0.5px;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 25px;
      position: relative;
    }

    .dropdown {
      position: relative;
    }

    .dropbtn {
      background: none;
      border: none;
      cursor: pointer;
      font-weight: 500;
      color: #333;
      font-size: 15px;
      transition: all 0.3s ease;
      border-radius: 5px;
      padding: 8px 14px;
    }

    /* Hover effect for main navbar buttons */
    .dropbtn:hover,
    .dropbtn.active {
      color: white;
      background: linear-gradient(135deg, #7b5cff, #4ea1ff);
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(123, 92, 255, 0.25);
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 40px;
      left: 0;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      border-radius: 8px;
      min-width: 180px;
      z-index: 200;
      flex-direction: column;
      overflow: hidden;
      animation: fadeIn 0.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-content a {
      color: #333;
      padding: 10px 15px;
      text-decoration: none;
      display: block;
      font-size: 14px;
      transition: all 0.3s ease;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .dropdown-content a:hover {
      background: linear-gradient(135deg, #7b5cff, #4ea1ff);
      color: white;
      padding-left: 20px;
    }

    nav a {
      text-decoration: none;
      font-weight: 500;
      font-size: 15px;
      transition: all 0.3s ease;
      color: #333;
      padding: 8px 14px;
      border-radius: 5px;
    }

    nav a:hover {
      background: linear-gradient(135deg, #7b5cff, #4ea1ff);
      color: white;
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(123, 92, 255, 0.25);
    }

        .dashboard-cards {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 30px;
    }

    .card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      width: 280px;
      padding: 25px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(123, 92, 255, 0.25);
    }

    .card .icon {
      font-size: 38px;
      margin-bottom: 15px;
    }

    .card h3 {
      font-size: 18px;
      color: #222;
      margin-bottom: 8px;
    }

    .card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 15px;
    }

    .card a {
      display: inline-block;
      padding: 8px 18px;
      background: linear-gradient(135deg, #7b5cff, #4ea1ff);
      color: #fff;
      border-radius: 20px;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s ease;
    }

    .card a:hover {
      background: linear-gradient(135deg, #4ea1ff, #7b5cff);
      box-shadow: 0 4px 12px rgba(123, 92, 255, 0.3);
      transform: translateY(-2px);
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 15px;
    }

    h2 {
      font-size: 30px;
      margin-bottom: 10px;
      color: #111;
    }

    p {
      color: #555;
      font-size: 16px;
      margin-bottom: 25px;
    }

    .buttons {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .buttons a {
      display: inline-block;
      padding: 12px 30px;
      border-radius: 30px;
      background: linear-gradient(135deg, #7b5cff, #4ea1ff);
      color: white;
      text-decoration: none;
      font-size: 15px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(123, 92, 255, 0.25);
    }

    .buttons a:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(123, 92, 255, 0.35);
    }

    footer {
      text-align: center;
      padding: 15px 0;
      font-size: 13px;
      color: #555;
      background: rgba(255, 255, 255, 0.8);
      border-top: 1px solid rgba(0,0,0,0.05);
    }

    /* Show dropdown when active */
    .dropdown.active .dropdown-content {
      display: flex;
    }
  </style>
</head>
<body>
  <header>
    <h1>♻️ Product Swap</h1>
    <nav>
      <div class="dropdown">
        <button class="dropbtn">Products ▾</button>
        <div class="dropdown-content">
          <a href="../public/add_product.html">Add Product</a>
          <a href="../includes/my_products.php">My Products</a>
          <a href="../public/view_products.html">View All Products</a>
        </div>
      </div>

      <div class="dropdown">
        <button class="dropbtn">Requests ▾</button>
        <div class="dropdown-content">
          <a href="../public/my_request.html">My Requests</a>
          <a href="../public/view_request.html">Incoming Requests</a>
        </div>
      </div>

      <a href="logout.php">Logout</a>
    </nav>
  </header>

    <main>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
    <p>Manage your swaps, track your requests, and stay connected!</p>

    <div class="dashboard-cards">
      <div class="card">
        <div class="icon">📦</div>
        <h3>My Products</h3>
        <p>View, edit, or manage all products you’ve listed for swapping.</p>
        <a href="../includes/my_products.php">View Products</a>
      </div>

      <div class="card">
        <div class="icon">🔄</div>
        <h3>Swap Requests</h3>
        <p>Check incoming and sent requests to track your swap status.</p>
        <a href="../public/my_request.html">View Requests</a>
      </div>
    </div>
  </main>


  <footer>
    © 2025 Product Swap | Built by Nikit Singh
  </footer>

  <script>
    // Make dropdowns toggleable and close on outside click
    document.querySelectorAll('.dropbtn').forEach(button => {
      button.addEventListener('click', (e) => {
        e.stopPropagation();
        const dropdown = button.parentElement;
        document.querySelectorAll('.dropdown').forEach(d => {
          if (d !== dropdown) d.classList.remove('active');
        });
        dropdown.classList.toggle('active');
      });
    });

    // Close dropdowns on outside click
    document.addEventListener('click', () => {
      document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
    });
  </script>
</body>
</html>
