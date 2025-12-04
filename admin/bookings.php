<?php
include '../includes/db.php';
session_start();

// Protect admin route
if (!isset($_SESSION['admin'])) {
    header('Location: ../admin/index.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
    if ($del) {
        echo "<script>alert('Booking deleted'); window.location.href='bookings.php';</script>";
        exit;
    } else {
        echo "<script>alert('Delete failed: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch bookings with room type
$query = "SELECT b.*, r.type FROM bookings b JOIN rooms r ON b.room_id = r.id ORDER BY b.id DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Bookings - BlueSky Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body { 
      font-family: 'Poppins', sans-serif; margin: 0; display: flex; background: #f5f9ff; }
    .sidebar { 
      width: 250px; 
      background: #0056b3;
      color: white; 
      display: flex;
      flex-direction: column;
      padding: 20px; 
      height: 94vh;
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
    .logout { 
      margin-top: auto;
      
      text-align: center; 
    
      }
    .logout a { 
      background: white; 
      color: #b30000ff;
       padding: 10px 20px;
       border-radius: 6px; 
       text-decoration: none; 
       font-weight: 600; 

      }
    .logout a:hover { 
      background: #ffffffff; 
      color: #800000; }

    .content { 
      flex: 1;
       padding: 30px; 
    }
    h1 { 
      color: #0056b3;
       margin-bottom: 20px; 
    }

    table {
       width: 100%; 
      border-collapse: collapse; 
      margin-bottom: 30px; 
      background: white;
       border-radius: 10px;
       overflow: hidden; 
      box-shadow: 0 4px 10px rgba(0,0,0,0.06); 
    }
    th, td { 
      padding: 12px; 
      border-bottom: 1px solid #eee; 
      text-align: left; 
      font-size: 14px;
     }
    th {
       background: #0056b3;
       color: white;
     }
    tr:last-child td { 
      border-bottom: none; 
    }
    .btn {
       padding: 8px 12px;
       border-radius: 6px;
       text-decoration: none; 
      color: white;
       font-size: 13px; 
    }
    .delete {
       background: #dc3545;
     }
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

<div class="content">
  <h1>Bookings</h1>

  <table>
    <tr>
      <th>ID</th>
      <th>Guest</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Room Type</th>
      <th>Check-in</th>
      <th>Check-out</th>
      <th>Total (₦)</th>
      <th>Action</th>
    </tr>
    <?php if (mysqli_num_rows($result) === 0): ?>
      <tr><td colspan="9" style="text-align:center;">No bookings yet</td></tr>
    <?php else: ?>
      <?php while($b = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $b['id']; ?></td>
          <td><?php echo htmlspecialchars($b['fullname']); ?></td>
          <td><?php echo htmlspecialchars($b['email']); ?></td>
          <td><?php echo htmlspecialchars($b['phone']); ?></td>
          <td><?php echo htmlspecialchars($b['type']); ?></td>
          <td><?php echo htmlspecialchars($b['check_in']); ?></td>
          <td><?php echo htmlspecialchars($b['check_out']); ?></td>
          <td><?php echo number_format($b['total_price']); ?></td>
          <td>
            <a href="bookings.php?delete=<?php echo $b['id']; ?>" class="btn delete" onclick="return confirm('Delete this booking?');">Delete</a>
          </td>
        </tr>
      <?php } ?>
    <?php endif; ?>
  </table>
</div>

</body>
</html>

<script>
  (function() {
    const els = Array.from(document.querySelectorAll('section, .content, table, tr, .btn, form'));
    els.forEach(el => { el.classList.add('reveal'); });
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target);} });
      }, { threshold: 0.1 });
      els.forEach(el => io.observe(el));
    } else {
      els.forEach(el => el.classList.add('in-view'));
    }
  })();
</script>
</html>