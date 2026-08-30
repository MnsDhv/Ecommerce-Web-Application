<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add Product - Monokart</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fefcf9;
      padding: 40px;
      color: #333;
    }

    h2 {
      color: #4b2e2e;
    }

    form {
      max-width: 500px;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      margin-top: 20px;
      padding: 12px 20px;
      background: #4b2e2e;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
    }

    button:hover {
      background: #5d3a3a;
    }
  </style>
</head>
<body>

<h2>Add New Product</h2>

<form action="add_product.php" method="POST">
  <label for="name">Product Name:</label>
  <input type="text" name="name" required>

  <label for="price">Price (₹):</label>
  <input type="number" name="price" step="0.01" required>

  <label for="image">Image Path (e.g., assets/images/jacket.jpg):</label>
  <input type="text" name="image" required>

  <label for="description">Description:</label>
  <textarea name="description" rows="5" required></textarea>

  <button type="submit">➕ Add Product</button>
</form>

</body>
</html>
