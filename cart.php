<?php
session_start();
include 'db_connect.php';

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
  $product_id = intval($_POST['product_id']);
  $quantity = intval($_POST['quantity']);
  $name = $_POST['product_name'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $size = $_POST['size'];

  if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

  // merge logic
  $found = false;
  foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id && $item['size'] == $size) {
      $item['quantity'] += $quantity;
      $found = true;
      break;
    }
  }

  if (!$found) {
    $_SESSION['cart'][] = [
      'id' => $product_id,
      'name' => $name,
      'price' => $price,
      'quantity' => $quantity,
      'image' => $image,
      'size' => $size
    ];
  }
}
// Handle quantity update
if (isset($_POST['update_quantity'])) {
  $index = intval($_POST['item_index']);
  $new_qty = max(1, intval($_POST['quantity']));
  if (isset($_SESSION['cart'][$index])) {
    $_SESSION['cart'][$index]['quantity'] = $new_qty;
  }
}

// Handle remove item
if (isset($_POST['remove_item'])) {
  $index = intval($_POST['item_index']);
  if (isset($_SESSION['cart'][$index])) {
    array_splice($_SESSION['cart'], $index, 1);
  }
}


?>

<!DOCTYPE html>
<html>
<head>
  <title>Monokart - Your Cart</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fefcf9;
      margin: 0;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #4b2e2e;
    }

    .cart-container {
      display: flex;
      flex-direction: column;
      gap: 20px;
      max-width: 900px;
      margin: auto;
    }

    .cart-item {
      display: flex;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .cart-item img {
      width: 150px;
      object-fit: cover;
    }

    .cart-details {
      flex: 1;
      padding: 15px;
    }

    .cart-details h3 {
      margin: 0;
      color: #4b2e2e;
    }

    .cart-details p {
      margin: 5px 0;
    }

    .cart-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
    }

    .cart-actions input[type="number"] {
      width: 60px;
      padding: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .cart-actions button {
      background: #4b2e2e;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
    }

    .cart-actions .remove-btn {
      background: #c0392b;
    }

    .total {
      text-align: right;
      font-size: 1.2rem;
      margin-top: 20px;
      color: #4b2e2e;
    }

    .checkout-btn {
      background: #4b2e2e;
      color: #fff;
      padding: 12px 25px;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      display: block;
      margin: 20px auto;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .cart-item {
        flex-direction: column;
      }

      .cart-item img {
        width: 100%;
      }

      .cart-actions {
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>
  

<h2>🛒 Your Monokart Cart</h2>

<div class="cart-container">
  <?php
  $total = 0;
  if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $index => $item):
      $subtotal = $item['price'] * $item['quantity'];
      $total += $subtotal;
  ?>
    <div class="cart-item">
      <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Product Image">
      <div class="cart-details">
        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
        <p>Size: <?php echo isset($item['size']) ? $item['size'] : 'M'; ?></p>
        <p>Price: ₹<?php echo $item['price']; ?></p>
        <p>Subtotal: ₹<?php echo $subtotal; ?></p>
        <div class="cart-actions">
              <<form method="post" action="cart.php">
              <input type="hidden" name="item_index" value="<?php echo $index; ?>">
      <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
      <button type="submit" name="update_quantity">Update</button>
    </form>

          <form method="post" action="cart.php">
  <input type="hidden" name="item_index" value="<?php echo $index; ?>">
  <button type="submit" name="remove_item" class="remove-btn">Remove</button>
</form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="total">
    <strong>Total: ₹<?php echo $total; ?></strong>
  </div>
  <a href="checkout.php"><button class="checkout-btn">Proceed to Checkout</button></a>

  <?php
  } else {
    echo "<p style='text-align:center;'>🛒 Your cart is empty.</p>";
  }
  ?>
</div>

</body>
</html>
