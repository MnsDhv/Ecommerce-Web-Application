<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $cart = $_SESSION['cart'] ?? [];
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $stmt = $conn->prepare("INSERT INTO orders (user_name, address, phone, total) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $name, $address, $phone, $total);
    $stmt->execute();

    // Clear cart after order
    unset($_SESSION['cart']);

    echo "<script>
            alert('✅ Order Placed Successfully!');
            window.location.href = 'index.php';
          </script>";
    exit;
}
?>
