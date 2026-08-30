<?php
include 'db_connect.php';

if (isset($_POST['update_status'])) {
  $order_id = intval($_POST['order_id']);
  $new_status = mysqli_real_escape_string($conn, $_POST['status']);

  $query = "UPDATE orders SET status = '$new_status' WHERE id = $order_id";
  mysqli_query($conn, $query);
}
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Orders | Monokart</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f9f6f2;
      color: #333;
    }

    header {
      background-color: #4b2e2e;
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 1.8rem;
    }

    .container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #4b2e2e;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #f3e5dc;
      color: #4b2e2e;
      font-weight: 600;
    }

    tr:hover {
      background-color: #fef9f6;
    }

    .status {
      padding: 6px 10px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      display: inline-block;
    }

    .status.Pending {
      background-color: #fce4e4;
      color: #c0392b;
    }

    .status.Confirmed {
      background-color: #eafaf1;
      color: #2ecc71;
    }

    .status.Delivered {
      background-color: #e3f2fd;
      color: #2980b9;
    }

    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: white;
        padding: 10px;
      }

      td {
        padding: 10px;
        text-align: right;
        position: relative;
      }

      td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        font-weight: bold;
        color: #555;
        text-align: left;
      }
    }
  </style>
</head>
<body>

<header>
  Admin Panel - Orders
</header>

<div class="container">
  <h2>📦 All Orders</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Product ID</th>
          <th>Status</th>
          <th>Date</th>
          <th>Customer</th>
          <th>Address</th>
          <th>Phone</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td data-label="Order ID"><?php echo $row['id']; ?></td>
            <td data-label="Product ID"><?php echo $row['product-id']; ?></td>
            <td data-label="Status">
  <form method="post" action="">
    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
    <select name="status">
      <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
      <option value="Success" <?php if($row['status']=='Success') echo 'selected'; ?>>Success</option>
    </select>
    <button type="submit" name="update_status">✔️</button>
  </form>
</td>

            <td data-label="Date"><?php echo $row['order_date']; ?></td>
            <td data-label="Customer"><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td data-label="Address"><?php echo htmlspecialchars($row['address']); ?></td>
            <td data-label="Phone"><?php echo $row['phone']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="text-align: center;">No orders found.</p>
  <?php endif; ?>
</div>

</body>
</html>
