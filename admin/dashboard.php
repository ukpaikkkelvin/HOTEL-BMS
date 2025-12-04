<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../admin/index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - BlueSky Hotel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: #f0f4ff;
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: #0056b3;
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 12px;
      margin: 6px 0;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background: #003f80;
    }

    .content {
      flex: 1;
      padding: 40px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .topbar h1 {
      color: #0056b3;
      font-size: 24px;
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      color: #0056b3;
      margin-bottom: 10px;
    }

    .logout {
      margin-top: auto;
      text-align: center;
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

<div class="content">
  <div class="topbar">
    <h1>Welcome, <?php echo $_SESSION['admin']; ?>👋.. </h1>
  </div>

  <div class="card-container">
    <div class="card" style='display:flex; flex-direction:column; align-items:center; justify-content:center;'>
      <h3>Rooms</h3>
      <p>View, add, or edit hotel rooms.</p>
      <a href="../admin/rooms.php" style="color:green; padding:0px 90px; text-decoration:none; font-weight:600; border-top:1px solid grey;">Manage</a>
    </div>

    <div class="card">
      <h3>Bookings</h3>
      <p>Check all customer bookings and reservations.</p>
      <a href="../admin/bookings.php" style="color:orange; padding:0px 90px; text-decoration:none; font-weight:600;  border-top:1px solid grey;">View</a>
    </div>
    
    <div class="card" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
        <h3>Logout</h3>
      <a href="../admin/logout.php" style="color:red;   text-decoration:none; font-weight:600; "><i class="fa fa-sign-out" aria-hidden="true"></i></a>
    </div>
  </div>
</div>

</body>
</html>
