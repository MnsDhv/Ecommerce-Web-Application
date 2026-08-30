<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Products - Monokart</title>
  <style>
    table { width: 100%; border-collapse: collapse; margin-top: 30px; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background-color: #4b2e2e; color: white; }
    td img { width: 50px; }
    a, button {
      padding: 6px 12px;
      background: #4b2e2e;
      color: white;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      cursor: pointer;
    }
    a:hover, button:hover { background-color: #5d3a3a; }
  </style>
</head>
<body>
  <h1>Manage Products</h1>

  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <th>Description</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><img src="<?= $row['image'] ?>" alt=""></td>
        <td><?= $row['name'] ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><?= $row['description'] ?></td>
        <td>
          <a href="edit_product.php?id=<?= $row['id'] ?>">Edit</a>
          <button onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <script>
    function confirmDelete(id) {
      if (confirm("Are you sure you want to delete this product?")) {
        window.location.href = 'delete_product.php?id=' + id;
      }
    }
  </script>
</body>
</html>
