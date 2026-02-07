
<?php
session_start();
// Enable output buffering so header redirects work even after buffered output
ob_start();

if (!isset($_SESSION['user_id'])) {
  $_SESSION['error'] = "Please log in to book.";
  $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
  header("Location: ../main/login.php");
  exit;
}

include '../includes/db.php';
 include '../includes/header.php'; 
 include '../includes/email.php'; 



if (isset($_GET['id'])) {
  $room_id = (int)$_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM rooms WHERE id='$room_id'");
  $room = $result ? mysqli_fetch_assoc($result) : null;
  if (!$room) {
    echo '<section class="content" style="padding:120px 20px 80px; max-width:800px; margin:0 auto;">'
       . '<div class="alert error" role="alert" style="margin:15px 0;">'
       . 'Room not found. <a href="rooms.php" style="color:#0047ab;">Go back to rooms</a>.'
       . '</div></section>';
    include "../includes/footer.php";
    exit;
  }
} else {
  echo '<section class="content" style="padding:120px 20px 80px; max-width:800px; margin:0 auto;">'
     . '<div class="alert error" role="alert" style="margin:15px 0;">'
     . 'Invalid room request. <a href="rooms.php" style="color:#0047ab;">Browse rooms</a>.'
     . '</div></section>';
  include "../includes/footer.php";
  exit;
}



$prefill = ['name' => '', 'email' => '', 'phone' => ''];
if (isset($_SESSION['user_id'])) {
  $uid = $_SESSION['user_id'];
  $stmtU = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
  $stmtU->bind_param("i", $uid);
  $stmtU->execute();
  $resU = $stmtU->get_result();
  if ($resU && $resU->num_rows === 1) {
    $u = $resU->fetch_assoc();
    $prefill['name'] = $u['name'] ?? '';
    $prefill['email'] = $u['email'] ?? '';
    $prefill['phone'] = $u['phone'] ?? '';
  }
  $stmtU->close();
}



if (isset($_POST['book_now'])) {
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];

  $today = date('Y-m-d');
  $ci = strtotime($checkin);
  $co = strtotime($checkout);
  $t  = strtotime($today);

  if ($ci === false || $co === false) {
    echo "<script>alert('Please select valid dates.');</script>";
  } elseif ($ci < $t) {
    echo "<script>alert('Check-in cannot be before today.');</script>";
  } elseif ($co <= $ci) {
    echo "<script>alert('Check-out must be after check-in.');</script>";
  } else {
    $days = ($co - $ci) / (60*60*24);
    $total = $days * $room['price'];
    $insert = "INSERT INTO bookings (room_id, fullname, email, phone, check_in, check_out, total_price)
               VALUES ('$room_id', '$name', '$email', '$phone', '$checkin', '$checkout', '$total')";
    if (mysqli_query($conn, $insert)) {
      $bookingId = mysqli_insert_id($conn);
      $confirmNumber = 'CONF-' . date('Ymd') . '-' . $bookingId;
      $send = send_booking_confirmation($conn, [
        'booking_id' => $bookingId,
        'name' => $name,
        'email' => $email,
        'room_type' => $room['type'],
        'room_number' => $room_id,
        'check_in' => $checkin,
        'check_out' => $checkout,
        'total' => $total,
        'confirmation_number' => $confirmNumber,
      ]);
      $_SESSION['email_status'] = $send['success'] ? 'sent' : 'failed';
      header("Location: ../main/success.php?name=$name&total=$total&cn=$confirmNumber");
      exit;
    } else {
      echo "Error: " . mysqli_error($conn);
    }
}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Room - <?php echo $room['type']; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;

  }
    body{
    background:#f8f9fa;
    color:#333;
  }
    header{
    background:#0047ab;
    color:#fff; 
    height:40vh; 
    display:flex; 
    justify-content:center; 
    align-items:center; 
    padding:20px;
    text-align:center; 
  
  }
    .container{
    max-width:1000px;
    margin:40px auto;
    background:#fff;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    overflow:hidden;
  }
    .room-info{
    display:flex;
    flex-wrap:wrap;
  }
    .room-info img{
    width:100%;
    max-width:500px;
    object-fit:cover;
  }
    .details{
    flex:1;
    padding:30px;
  }
    .details h2{
    color:#0047ab;
    margin-bottom:10px;
  }
    .details p{
    margin-bottom:10px;
  
  }
    form{
      padding:30px;
      border-top:1px solid #eee;
    }
    form input,form label{
      display:block;
      width:100%;
      margin-bottom:15px;
    }
    form input{
      padding:10px
      ;border:1px solid #ccc;
      border-radius:6px;
    }
    button{
      background:#0047ab;
      color:#fff;
      border:none;
      padding:12px 25px;
      border-radius:6px;
      cursor:pointer;
      font-weight:600;
    }
    button:hover{
      background:#003580;
    }
    footer{
      text-align:center;
      padding:20px;
      background:#0047ab;
      color:white;
      margin-top:40px;
    }
    @media(max-width:768px){
      .room-info{
        flex-direction:column;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Book Your Stay</h1>
</header>

<div class="container">
  <div class="room-info">
    <img src="../assets/images/<?php echo $room['image']; ?>" alt="<?php echo $room['type']; ?>">
    <div class="details">
      <h2><?php echo $room['type']; ?></h2>
      <p><strong>₦<?php echo number_format($room['price']); ?></strong> / night</p>
      <p><?php echo $room['description']; ?></p>
    </div>
  </div>

  <form method="POST">

    <h3 style="color:#0047ab;">Booking Details</h3>


    <?php if (!isset($_SESSION['user_id'])): ?>
      
      <p style="margin-bottom:10px;color:#666;">Have an account? <a href="login.php" style="color:#0047ab;">Log in</a> to auto-fill your details.</p>

    <?php endif; ?>

    <input type="text" name="fullname" placeholder="Full Name" required value="<?= htmlspecialchars($prefill['name']); ?>">

    <input type="email" name="email" placeholder="Email Address" required value="<?= htmlspecialchars($prefill['email']); ?>">

    <input type="text" name="phone" placeholder="Phone Number" required value="<?= htmlspecialchars($prefill['phone']); ?>">

    <label>Check-in Date</label>
    <input type="date" name="checkin" id="checkin" required min="<?php echo date('Y-m-d'); ?>">
    <label>Check-out Date</label>
    <input type="date" name="checkout" id="checkout" required min="<?php echo date('Y-m-d'); ?>">
    <button type="submit" name="book_now">Confirm Booking</button>
  </form>
</div>

<?php
  include "../includes/footer.php";
?>
</body>
</html>

<script>
 
  const ci = document.getElementById('checkin');
  const co = document.getElementById('checkout');
  if (ci && co) {
    const today = new Date().toISOString().slice(0,10);
    ci.setAttribute('min', today);
    co.setAttribute('min', today);
    ci.addEventListener('change', () => {
      const val = ci.value;
      if (val) {
        co.min = val; 
      }
    });
  }
</script>
</html>
