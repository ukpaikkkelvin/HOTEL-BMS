<?php
include '../includes/db.php';
// include_once '../includes/sidebar.php';
session_start();


if (!isset($_SESSION['admin'])) {
    
    header("Location: ../admin/index.php");
    exit;
}

if (isset($_POST['add_room'])) {
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // File handling
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    // Validate that an image was selected
    if ($image_name == "") {
        echo "<script>alert('Please select an image');</script>";
        exit;
    }

    $upload_dir = "../uploads/";
    $upload_path = $upload_dir . basename($image_name);

    // Make sure upload directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    
    if (move_uploaded_file($tmp_name, $upload_path)) {
        $query = "INSERT INTO rooms (type, price, description, image) 
                  VALUES ('$type', '$price', '$description', '$image_name')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "<script>alert('Room added successfully'); window.location.href='rooms.php';</script>";
        } else {
            echo "<script>alert('Database insert failed: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image');</script>";
    }
}


if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    
    $imgQuery = mysqli_query($conn, "SELECT image FROM rooms WHERE id = $id");
    $imgData = mysqli_fetch_assoc($imgQuery);

    if ($imgData) {
        $image_path = "../uploads/" . $imgData['image'];
        if (file_exists($image_path)) {
            unlink($image_path); 
        }

        
        $delete = mysqli_query($conn, "DELETE FROM rooms WHERE id = $id");

        if ($delete) {
            echo "<script>alert('Room deleted successfully'); window.location='rooms.php';</script>";
        } else {
            echo "<script>alert('Failed to delete room: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Room not found');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Rooms - BlueSky Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      display: flex;
      background: #f5f9ff;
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
      color: #800000;
    }
    .content {
      flex: 1;
      padding: 30px;
      width: 750px;
    }

    h1 {
      color: #0056b3;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }

    th, td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: left;
    }

    th {
      background: #0056b3;
      color: white;
    }

    img {
      width: 100px;
      border-radius: 6px;
    }

    .btn {
      padding: 8px 12px;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      font-size: 14px;
      margin-right: 5px;
    }

    .edit {
       color: #28a745; 
       }
    .delete { 
      color: #dc3545;
       }

    .add-form {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 500px;
    }

    input, textarea {

      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      
    }

    button {

      background: #0056b3;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;

    }

    button:hover {

      background: #003f80;


    }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>BlueSky Admin</h2>
  <a href="dashboard.php"><i class="fa fa-home" aria-hidden="true"></i>Dashboard</a>
  <a href="rooms.php"><i class="fa fa-bed" aria-hidden="true"></i> Manage Rooms</a>
  <a href="bookings.php"><i class="fa fa-book" aria-hidden="true"></i> View Bookings</a>
  <div class="logout">
    <a href="logout.php">Logout <i class="fa fa-sign-out" aria-hidden="true"></i></a>
  </div>
</div>

<div class="content">
  <h1>Manage Rooms</h1>

  <?php
$query = "SELECT * FROM rooms ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>


<?php if (mysqli_num_rows($result) == 0): ?>
  <tr><td colspan="6" align="center">No rooms added yet</td></tr>
<?php endif; ?>





  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Type</th>
      <th>Price (₦)</th>
      <th>Description</th>
      <th>Action</th>
    </tr>

    <?php while($room = mysqli_fetch_assoc($result)) { ?>
      <tr>

        <td><?php echo $room['id']; ?></td>

        <td>
          <img src="../assets/images/<?php echo $room['image']; ?>" alt="" width="80" height="60" style="object-fit: cover;">
        </td>

        <td><?php echo htmlspecialchars($room['type']); ?></td>

        <td><?php echo number_format($room['price']); ?></td>

        <td><?php echo substr(htmlspecialchars($room['description']), 0, 60); ?>...</td>

        <td>
          <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="btn edit">Edit</a>
          <a href="rooms.php?delete=<?php echo $room['id']; ?>" class="btn delete" onclick="return confirm('Delete this room?');">Delete</a>
        </td>

      </tr>
    <?php } ?>
   
  </table>

  <div class="add-form">
    <h3>Add New Room</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="type" placeholder="Room Type" required>
      <input type="number" name="price" placeholder="Price per night" required>
      <textarea name="description" placeholder="Room Description" rows="4" required></textarea>
      <input type="file" name="image" required>
      <button type="submit" name="add_room">Add Room</button>
    </form>
  </div>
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
