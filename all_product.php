<?php
include 'db_connect.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monokart</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="script" href="assets/js/script.js">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            border: 0;
            margin: 0;
        }
        .product-container {
            margin-top: 50px;
            padding-top: 50px;
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding: 40px;
            justify-content: center;
        }
        .product-container {
  margin-top: 50px;
  padding-top: 50px;
  margin-bottom: 100px; /* ✅ New line */
  display: flex;
  flex-wrap: wrap;
  gap: 24px;
  padding: 40px;
  justify-content: center;
}

        .product-card {
            width: 260px;
            border: 1px solid #ccc;
            padding: 16px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .product-card:hover {
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        }
        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 6px;
        }
        .product-name {
            font-size: 18px;
            font-weight: bold;
            margin-top: 12px;
        }
        .description {
            font-size: 14px;
            color: #666;
            margin: 10px 0;
        }
        .price {
            font-size: 16px;
            margin: 8px 0;
        }
        .price .mrp {
            text-decoration: line-through;
            color: #999;
            margin-right: 8px;
        }
        .discount {
            color: green;
            font-weight: bold;
        }
        .rating {
            margin-top: 6px;
            font-size: 14px;
            color: #f39c12;
        }
     
.product-container {
  margin-bottom: 100px; /* Add this line */
}



    </style>
    
</head>
<body>

    <div class="navbar">
    <div class="logo">MenStyle</div>

    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="ABOUT.html">About</a>
      <a href="CONTACT.html">Contact</a>
      <a href="Login-Register.html">LOGIN</a>
  
  <a href="cart.php">🛒 Cart</a>
  <a href="checkout.php">💳 Checkout</a>
    </div>

    <div class="action-buttons">
      
  <div class="search-container">
    <input type="text" placeholder="Search products...">
    <i class=""></i>
  </div>
      <button class="cart-button" a href="/Cart.HTML">Cart</button>
    </div>
  </div>
 <main>
<div class="product-container">
    <?php while($row = mysqli_fetch_assoc($result)) {
        $final_price = $row['mrp'] - ($row['mrp'] * $row['discount'] / 100);
    ?>
    <div class="product-card">
    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">

    <div class="product-name"><?php echo $row['name']; ?></div>
    <div class="description"><?php echo substr($row['description'], 0, 60); ?>...</div>
    <div class="price">
        <span class="mrp">₹<?php echo number_format($row['mrp'], 2); ?></span>
        ₹<?php echo number_format($final_price, 2); ?>
    </div>
    <div class="discount"><?php echo $row['discount']; ?>% OFF</div>
    <div class="rating">⭐ <?php echo $row['rating']; ?> (<?php echo $row['rating_count']; ?> reviews)
  <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
  </div>
</div>
<?php } ?>
</main>

<footer style="background-color:#1e1e2f; color:#eee; font-family:'Segoe UI', sans-serif; padding:40px 20px 20px;">
  <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:40px; max-width:1200px; margin:auto;">
    
    <div style="flex:1 1 200px;">
      <h2 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Monokart</h2>
      <p style="font-size:14px; color:#aaa;">Your trusted fashion store</p>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Support</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="contact.php" style="color:#ccc; text-decoration:none; font-size:14px;">Contact Us</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Returns</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Shipping Info</a></li>
      </ul>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Follow Us</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Instagram</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Facebook</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Twitter</a></li>
      </ul>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Admin</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="admin_login.php" style="color:#ccc; text-decoration:none; font-size:14px;">👨‍💻 Admin Login</a></li>
      </ul>
    </div>

  </div>

  <div style="margin-top:30px; border-top:1px solid #333; text-align:center; padding:15px; font-size:14px; color:#aaa;">
    <p>&copy; <?php echo date('Y'); ?> Monokart.in • All Rights Reserved</p>
  </div>
</footer>



</body>
</html>