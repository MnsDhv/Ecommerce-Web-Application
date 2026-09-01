<?php
include 'db_connect.php'; // Ensure this file connects to your MySQL

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $subject = trim($_POST['subject']);
  $message = trim($_POST['message']);

  if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
    $sql = "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    
    if ($stmt->execute()) {
      $success = "Message sent successfully!";
    } else {
      $error = "Failed to send message.";
    }
  } else {
    $error = "Please fill in all fields.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - Monokart</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #fefcf9;
      color: #333;
    }
    header {
      margin-top: 100px;
      padding-top: 50px;
      background: #4b2e2e;
      color: white;
      text-align: center;
      padding: 20px;
    }
    .contact-container {
      max-width: 700px;
      margin: 30px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h2 {

      text-align: center;
      color: #4b2e2e;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    label {
      margin-top: 10px;
      font-weight: 600;
    }
    input, textarea {
      padding: 10px;
      margin-top: 5px;
      border-radius: 8px;
      border: 1px solid #ccc;
      resize: vertical;
    }
    button {
      margin-top: 20px;
      padding: 12px;
      background: #4b2e2e;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background: #5d3a3a;
    }
    .map {
      margin-top: 30px;
      width: 100%;
      height: 300px;
      border-radius: 12px;
      overflow: hidden;
    }
    iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo">MonoKart

    </div>

    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="/myshop/all_product.php">Products</a>
      <a href="ABOUT.html">About</a>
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


  <header>
    <h1>Contact Us</h1>
  </header>

  <div class="contact-container">
    <h2>Send us a message</h2>
    <?php if (!empty($success)): ?>
  <p class="message" style="color: green; font-weight: bold;"><?= $success ?></p>
<?php elseif (!empty($error)): ?>
  <p class="message" style="color: red; font-weight: bold;"><?= $error ?></p>
<?php endif; ?>

    <form method="POST" action="">
  <label for="name">Name</label>
  <input type="text" name="name" id="name" required>

  <label for="email">Email</label>
  <input type="email" name="email" id="email" required>

  <label for="subject">Subject</label>
  <input type="text" name="subject" id="subject" required>

  <label for="message">Message</label>
  <textarea name="message" id="message" rows="5" required></textarea>

  <button type="submit">Send Message</button>
</form>


    <div class="map">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14684.984125111142!2d81.33062375!3d21.2161574!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a28ddff6c26abf1%3A0x1f0e35d9be139c72!2sBhilai%2C%20Chhattisgarh!5e0!3m2!1sen!2sin!4v1617183937604!5m2!1sen!2sin"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>
  </div>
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
