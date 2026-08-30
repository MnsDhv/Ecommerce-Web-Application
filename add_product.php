<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST["name"]);
    $price = floatval($_POST["price"]);
    $image = $conn->real_escape_string($_POST["image"]);
    $description = $conn->real_escape_string($_POST["description"]);

    $sql = "INSERT INTO products (name, price, image, description)
            VALUES ('$name', $price, '$image', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Product added successfully!');
        window.location.href='add_product_form.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
