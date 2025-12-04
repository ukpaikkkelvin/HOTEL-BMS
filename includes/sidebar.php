
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Room - BlueSky Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body { 
        font-family: 'Poppins', sans-serif; margin: 0; display: flex; background: #f5f9ff; height:100vh; }
    .sidebar { 
        width: 250px; background: #0056b3; color: white; display: flex; flex-direction: column; padding: 20px; }
    .sidebar h2 { 
        text-align: center; margin-bottom: 30px; }
    .sidebar a { color: white; text-decoration: none; padding: 12px; margin: 6px 0; border-radius: 8px; transition: background 0.3s; }
    .sidebar a:hover { background: #003f80; }
    .logout { margin-top: auto; text-align: center; }
    .logout a { background: white; color: #b30000ff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; }
    .logout a:hover { background: #ffffffff; color: #800000; }
    /* .content { flex: 1; padding: 30px; }
    h1 { color: #0056b3; margin-bottom: 20px; }
    .form-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
    input, textarea { width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #0056b3; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    button:hover { background: #003f80; }
    .preview { display: flex; align-items: center; gap: 12px; margin: 8px 0 16px; }
    .preview img { width: 120px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; } */
  </style>
  </head>
<body>

<div class="sidebar">
  <h2>BlueSky Admin</h2>

  <a href="dashboard.php"><i class="fa fa-home" aria-hidden="true"></i> Dashboard</a>
   <a href="rooms.php"><i class="fa fa-bed" aria-hidden="true"></i> Manage Rooms</a>
  <a href="bookings.php"><i class="fa fa-book" aria-hidden="true"></i> View Bookings</a>
  <div class="logout">
    <a href="logout.php">Logout <i class="fa fa-sign-out" aria-hidden="true"></i></a>
  </div>
</div>
