<?php
include 'db_connect.php';

// Step 1: Fetch product data by ID
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "SELECT * FROM products WHERE id = $id";
  $result = $conn->query($query);

  if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
  } else {
    echo "<p style='color:red;'>❌ Product not found.</p>";
    exit;
  }
} else {
  echo "<p style='color:red;'>❌ Invalid request.</p>";
  exit;
}

// Step 2: Update product in database after form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $description = $_POST['description'];

  $updateQuery = "UPDATE products SET name='$name', price='$price', image='$image', description='$description' WHERE id=$id";

  if ($conn->query($updateQuery)) {
    echo "<script>alert('✅ Product updated successfully!'); window.location.href='manage_products.php';</script>";
  } else {
    echo "<script>alert('❌ Failed to update product.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <style>
    form {
      max-width: 500px;
      margin: 50px auto;
      padding: 20px;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 8px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      margin-top: 15px;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #4b2e2e;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #5d3a3a;
    }
  </style>
</head>
<body>
  <form method="POST">
    <h2>Edit Product</h2>

    <label for="name">Product Name</label>
    <input type="text" id="name" name="name" value="<?= $product['name'] ?>" required>

    <label for="price">Price</label>
    <input type="number" id="price" name="price" step="0.01" value="<?= $product['price'] ?>" required>

    <label for="image">Image URL</label>
    <input type="text" id="image" name="image" value="<?= $product['image'] ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required><?= $product['description'] ?></textarea>

    <button type="submit">Update Product</button>
  </form>
</body>
</html>
