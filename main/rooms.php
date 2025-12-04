<?php
include('../includes/db.php');
include('../includes/header.php');


// Fetch all rooms
$result = mysqli_query($conn, "SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Rooms - BlueSky Hotel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f9ff;
      color: #333;
      margin: 0;
      padding: 0;
    }

    

    .container {
      max-width: 1100px;
      height:80vh;
      margin: 40px auto;
      padding: 0 20px;
      display: grid;
      place-content:center;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .room {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      height:100%;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

  
    .room img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .room-info {
      padding: 20px;
    }
/* 
    .room-info h3 {
      margin: 0 0 10px;
      color: #0056b3;
    } */

    .price {
      font-weight: bold;
      margin-bottom: 10px;
    }

    .room-info p {
      font-size: 14px;
      color: #555;
    }

    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 20px;
      background: #0056b3;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background: #003f80;
    }
  </style>
</head>
<body>

<header>
  <h1>Our Rooms</h1>
</header>

<div class="container">
  <?php while ($room = mysqli_fetch_assoc($result)) { ?>
    <div class="room">

      <img src="../assets/images/<?php echo $room['image']; ?>" alt="<?php echo $room['type']; ?>">
      
      <div class="room-info">
        <h3><?php echo $room['type']; ?></h3>
        <p class="price">₦<?php echo number_format($room['price']); ?> / night</p>
        <p><?php echo substr($room['description'], 0, 100); ?>...</p>
        <a href="book.php?id=<?php echo $room['id']; ?>" class="btn">Book Now</a>
      </div>
    </div>

  <?php } ?>
</div>
 <?php

include('../includes/footer.php');

 ?>
</body>
</html>
