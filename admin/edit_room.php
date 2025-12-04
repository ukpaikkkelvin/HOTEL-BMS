<?php
include '../includes/db.php';
session_start();

// Protect admin route
if (!isset($_SESSION['admin'])) {
    header('Location: ../admin/index.php');
    exit;
}

// Handle update
if (isset($_POST['submit'])) {
    $id = intval($_POST['id']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "";

    // If a new image was uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $upload_dir = "../assets/images/"; // keep consistent with admin list display
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $upload_path = $upload_dir . basename($image_name);

        if (move_uploaded_file($tmp_name, $upload_path)) {
            $sql = "UPDATE rooms SET type='$type', price='$price', description='$description', image='$image_name' WHERE id=$id";
        } else {
            echo "<script>alert('Failed to upload image');</script>";
            $sql = "UPDATE rooms SET type='$type', price='$price', description='$description' WHERE id=$id";
        }
    } else {
        $sql = "UPDATE rooms SET type='$type', price='$price', description='$description' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header('Location: rooms.php');
        exit;
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch room by id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM rooms WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $room = mysqli_fetch_assoc($result);
    if (!$room) {
        echo "<script>alert('Room not found'); window.location.href='rooms.php';</script>";
        exit;
    }
}
?>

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
        font-family: 'Poppins', sans-serif; margin: 0; display: flex; background: #f5f9ff; }
    .sidebar { 
        width: 250px; background: #0056b3; color: white; display: flex; flex-direction: column; padding: 20px; }
    .sidebar h2 { 
        text-align: center; margin-bottom: 30px; }
    .sidebar a { color: white; text-decoration: none; padding: 12px; margin: 6px 0; border-radius: 8px; transition: background 0.3s; }
    .sidebar a:hover { background: #003f80; }
    .logout { margin-top: auto; text-align: center; }
    .logout a { background: white; color: #b30000ff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; }
    .logout a:hover { background: #ffffffff; color: #800000; }
    .content { flex: 1; padding: 30px; }
    h1 { color: #0056b3; margin-bottom: 20px; }
    .form-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
    input, textarea { width: 100%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #0056b3; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    button:hover { background: #003f80; }
    .preview { display: flex; align-items: center; gap: 12px; margin: 8px 0 16px; }
    .preview img { width: 120px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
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
  <h1>Edit Room</h1>

  <div class="form-card">
    <form action="edit_room.php?id=<?php echo intval($room['id']); ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo intval($room['id']); ?>">

      <label for="type">Room Type</label>
      <input type="text" id="type" name="type" value="<?php echo htmlspecialchars($room['type']); ?>" required>

      <label for="price">Price (₦)</label>
      <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($room['price']); ?>" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($room['description']); ?></textarea>

      <div class="preview">
        <strong>Current image:</strong>
        <?php
          $currentImage = isset($room['image']) ? $room['image'] : '';
          $assetsPath = "../assets/images/" . $currentImage;
          $uploadsPath = "../uploads/" . $currentImage;
          $previewSrc = file_exists($assetsPath) ? $assetsPath : (file_exists($uploadsPath) ? $uploadsPath : '');
          if ($previewSrc) {
              echo '<img src="' . $previewSrc . '" alt="Current image">';
          } else {
              echo '<span>No image available</span>';
          }
        ?>
      </div>

      <label for="image">Upload New Image</label>
      <input type="file" id="image" name="image">

      <button type="submit" name="submit">Update Room</button>
    </form>
  </div>
</div>

</body>
</html>