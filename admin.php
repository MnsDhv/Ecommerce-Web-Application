<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit();
}
include 'db_connect.php';


// Total Products
$product_query = "SELECT COUNT(*) AS total_products FROM products";
$product_result = $conn->query($product_query);
$product_count = $product_result->fetch_assoc()['total_products'];

// Pending Orders
$order_query = "SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'Pending'";
$order_result = $conn->query($order_query);
$pending_count = $order_result->fetch_assoc()['pending_orders'];

// Registered Users Count
$user_query = "SELECT COUNT(*) AS total_users FROM user";
$user_result = $conn->query($user_query);

if ($user_result && $user_result->num_rows > 0) {
    $user_count = $user_result->fetch_assoc()['total_users'];
} else {
    $user_count = 0;  // Fallback in case of error
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Monokart Admin Panel</title>
  <link rel="stylesheet" href=""> <!-- External CSS file -->
  <style>


    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #fefcf9;
      color: #333;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 220px;
      height: 100%;
      background-color: #4b2e2e;
      color: white;
      padding-top: 20px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 15px 20px;
      color: white;
      text-decoration: none;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background-color: #5d3a3a;
    }

    .main {
      margin-left: 220px;
      padding: 30px;
    }

    h1 {
      color: #4b2e2e;
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      margin-bottom: 10px;
      color: #4b2e2e;
    }

    .card p {
      font-size: 0.9rem;
      color: #666;
    }

    .card button {
      margin-top: 10px;
      padding: 8px 14px;
      background: #4b2e2e;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .card button:hover {
      background: #5d3a3a;
    }
  



  </style>
</head>
<body>
<div class="sidebar">
  <h2>Admin</h2>
  <a href="admin.php">Dashboard</a>
  <a href="manage_products.php">Manage Products</a>
 <a href="orders.php">View Orders</a>
<a href="userdata.php">User Data</a>





<a href="admin_logout.php">LogOut</a>
</div>

  <div class="main">
    <h1>Welcome, Admin 👋</h1>

    <div class="card-container">
      <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $product_count; ?></p>
       <button onclick="window.location.href='manage_products.php'">View</button>
      </div>

      <div class="card">
        <h3>Pending Orders</h3>
        <p><?php echo $pending_count; ?></p>
        <button onclick="window.location.href='orders.php'">View</button>
      </div>

      <div class="card">
        <h3>Registered Users</h3>
        <p><?php echo $user_count; ?></p>
       <button onclick="window.location.href='userdata.php'">Manage</button>
      </div>

      <div class="card">
        <h3>Add Product</h3>
        <p>Upload new product info</p>
        <button onclick="window.location.href='add_product_form.php'">Add</button>
      </div>
    </div>
  </div>
</body>
</html>
