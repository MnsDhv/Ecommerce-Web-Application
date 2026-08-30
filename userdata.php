<?php
// userdata.php - with Deactivate/Ban Feature
include 'db_connect.php';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
  $user_id = (int)$_GET['id'];
  $action = $_GET['action'];

  if ($action === 'deactivate') {
    $conn->query("UPDATE user SET status='inactive' WHERE id=$user_id");
  } elseif ($action === 'ban') {
    $conn->query("UPDATE user SET status='banned' WHERE id=$user_id");
  } elseif ($action === 'activate') {
    $conn->query("UPDATE user SET status='active' WHERE id=$user_id");
  }

  header("Location: userdata.php");
  exit();
}

// Fetch all users
$result = $conn->query("SELECT * FROM user ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f4f4f4;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color: #4b2e2e;
      color: white;
    }
    a.btn {
      padding: 6px 12px;
      text-decoration: none;
      color: white;
      border-radius: 4px;
      font-size: 0.9rem;
    }
    .active { background: green; }
    .inactive { background: orange; }
    .banned { background: red; }
    .reactivate { background: #555; }
  </style>
</head>
<body>
  <h2>👥 All Users</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Status</th>
        <th>Created</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= $row['status'] ?? 'active' ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <?php if ($row['status'] === 'active'): ?>
              <a href="?action=deactivate&id=<?= $row['id'] ?>" class="btn inactive">Deactivate</a>
              <a href="?action=ban&id=<?= $row['id'] ?>" class="btn banned">Ban</a>
            <?php elseif ($row['status'] === 'inactive' || $row['status'] === 'banned'): ?>
              <a href="?action=activate&id=<?= $row['id'] ?>" class="btn reactivate">Activate</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
