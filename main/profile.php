<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

include '../includes/db.php';
include '../includes/profile_head.php';
include '../includes/footer.php';


$userId = $_SESSION['user_id'];

$user = ["name" => $_SESSION['user_name'], "email" => null];

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows === 1) {
  $row = $result->fetch_assoc();
  $user['name'] = $row['name'];
  $user['email'] = $row['email'];
}
$stmt->close();


$alert = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_name'])) {
  $newName = trim($_POST['name']);
  if ($newName === '') {
    $alert = ["type" => "error", "message" => "Name cannot be empty."];
  } else {
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $newName, $userId);
    if ($stmt->execute()) {
      $_SESSION['user_name'] = $newName;
      $user['name'] = $newName;
      $alert = ["type" => "success", "message" => "Your name has been updated."];
    } else {
      $alert = ["type" => "error", "message" => "Failed to update name. Please try again."];
    }
    $stmt->close();
  }
}


$bookings = [];
if (!empty($user['email'])) {
  $stmt = $conn->prepare("SELECT b.id, b.check_in, b.check_out, b.total_price, b.phone, r.type
                          FROM bookings b
                          INNER JOIN rooms r ON r.id = b.room_id
                          WHERE b.email = ?
                          ORDER BY b.id DESC");
  $stmt->bind_param("s", $user['email']);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) { $bookings[] = $row; }
  $stmt->close();
}
?>

<link rel="stylesheet" href="../css/main.css">

  <section class="profile-wrapper">
    <div class="profile-grid">
      <div class="profile-card">
        <h2>Welcome, <?= htmlspecialchars($user['name']); ?> 👋</h2>
        <?php if ($alert): ?>
          <div class="alert <?= $alert['type']; ?>"><?= htmlspecialchars($alert['message']); ?></div>
        <?php endif; ?>
        <div class="profile-info">
          <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? 'unknown'); ?></p>
        </div>
        <form method="post" class="profile-form">
          <label for="name">Edit display name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
          <button type="submit" name="update_name" class="btn primary">Save Changes</button>
        </form>
        <div class="profile-actions">
          <a class="btn link" href="../main/index.php">Go to Home</a>
          <a class="btn danger" href="../includes/logout.php">Logout</a>
        </div>
      </div>

      <div class="bookings-card">
        <h3>Your Bookings</h3>
        <?php if (empty($bookings)): ?>
          <p class="muted">No bookings found for your account.</p>
        <?php else: ?>
          <div class="table-wrap">
            <table class="bookings-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Room</th>
                  <th>Check-in</th>
                  <th>Check-out</th>
                  <th>Expiry</th>
                  <th>Total</th>
                  <th>Phone</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookings as $b): ?>
                  <tr>
                    <td><?= (int)$b['id']; ?></td>
                    <td><?= htmlspecialchars($b['type']); ?></td>
                    <td><?= htmlspecialchars($b['check_in']); ?></td>
                    <td><?= htmlspecialchars($b['check_out']); ?></td>
                    <td>
                      <?php
                        $ciTs = strtotime($b['check_in']);
                        $todayTs = strtotime(date('Y-m-d'));
                        if ($ciTs !== false && $ciTs < $todayTs) {
                          echo 'Expired';
                        } else {
                          echo htmlspecialchars($b['check_in']);
                        }
                      ?>
                    </td>
                    <td>₦<?= htmlspecialchars(number_format((float)$b['total_price'], 2)); ?></td>
                    <td><?= htmlspecialchars($b['phone']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</body>
</html>
