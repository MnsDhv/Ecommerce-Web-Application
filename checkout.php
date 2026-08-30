<?php
session_start();
include 'db_connect.php';

// If cart is empty, redirect
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
  echo "<h3>Your cart is empty.</h3>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $date = date('Y-m-d H:i:s');
  $status = 'Pending';

  foreach ($_SESSION['cart'] as $item) {
    $product_id = $item['id'];

    $sql = "INSERT INTO orders (`product-id`, `status`, `order_date`, `user_name`, `address`, `phone`)
            VALUES ('$product_id', '$status', '$date', '$name', '$address', '$phone')";
    mysqli_query($conn, $sql);
  }

  // Clear the cart after order
  unset($_SESSION['cart']);

  echo "<h2>✅ Order placed successfully!</h2>";
  echo "<a href='index.php'>Return to Shop</a>";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout - Monokart</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fefcf9;
      padding: 30px;
      color: #333;
    }

    h2 {
      text-align: center;
      color: #4b2e2e;
    }

    form {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      margin-top: 20px;
      background-color: #4b2e2e;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      width: 100%;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover {
      background-color: #5d3a3a;
    }
  </style>
</head>
<body>

<h2>🛒 Monokart Checkout</h2>

<form method="post">
  <label for="name">Full Name:</label>
  <input type="text" name="name" id="name" required>

  <label for="address">Delivery Address:</label>
  <textarea name="address" id="address" required></textarea>

  <label for="phone">Phone Number:</label>
  <input type="text" name="phone" id="phone" required>

  <button type="submit">Place Order</button>
</form>

</body>
</html>
