<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}


if (isset($_POST['add_admin'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);
  $hashed = password_hash($password, PASSWORD_DEFAULT);

  $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
  if (mysqli_num_rows($check) > 0) {
    $error = "Username already exists!";
  } else {
    mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('$username', '$hashed')");
    $success = "New admin added successfully!";
  }
}


if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM admins WHERE id=$id");
  $success = "Admin deleted!";
}

$admins = mysqli_query($conn, "SELECT * FROM admins ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Admins - BlueSky Hotel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f9ff;
      padding: 40px;
    }
    h2 {
      color: #0056b3;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      gap: 10px;
      margin-bottom: 30px;
    }
    input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      background: #0056b3;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #0056b3;
      color: white;
    }
    .msg {
      color: green;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .error {
      color: red;
      font-weight: 600;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>BlueSky Admin</h2>
  <a href="dashboard.php"><i class="fa fa-home" aria-hidden="true"></i>Dashboard</a>
  <a href="rooms.php"><i class="fa fa-bed" aria-hidden="true"></i> Manage Rooms</a>
  <a href="bookings.php"><i class="fa fa-book" aria-hidden="true"></i> View Bookings</a>
  <a href="admins.php"><i class="fa fa-user-shield" aria-hidden="true"></i> Manage Admins</a>

 
</div>

  <h2>Manage Admins</h2>

  <?php if(isset($success)) echo "<p class='msg'>$success</p>"; ?>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="New Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="add_admin">+Add Admin</button>
  </form>

  <table>
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Created</th>
      <th>Action</th>
    </tr>
    <?php while($admin = mysqli_fetch_assoc($admins)): ?>
      <tr>
        <td><?php echo $admin['id']; ?></td>
        <td><?php echo htmlspecialchars($admin['username']); ?></td>
        <td><?php echo date("M d, Y - h:i A", strtotime($admin['created_at'])); ?></td>
        <td>
          <a  style='color:red;'; href="admins.php?delete=<?php echo $admin['id']; ?>" onclick="return confirm('Delete this admin?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
