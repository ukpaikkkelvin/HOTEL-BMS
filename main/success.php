<?php
session_start();
include '../includes/header.php';

$name = isset($_GET['name']) ? $_GET['name'] : '';
$total = isset($_GET['total']) ? $_GET['total'] : 0;
$cn = isset($_GET['cn']) ? $_GET['cn'] : '';
$emailStatus = isset($_SESSION['email_status']) ? $_SESSION['email_status'] : null;
?>

<link rel="stylesheet" href="../css/main.css">
<section class="content reveal" style="padding:120px 20px 80px; max-width:800px; margin:0 auto;">
  <div style="background:#fff;max-width:650px;margin:auto;padding:32px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.06); text-align:center;">
    <h2 style="color:#0047ab; margin-bottom:10px;">Booking Successful 🎉</h2>
    <p>Thank you, <strong><?= htmlspecialchars($name); ?></strong>!</p>
    <p>Your total amount is <strong>₦<?= htmlspecialchars(number_format((float)$total)); ?></strong>.</p>
    <?php if ($cn): ?>
    <p>Your confirmation number is <strong><?= htmlspecialchars($cn); ?></strong>.</p>
    <?php endif; ?>
    <div style="margin-top:18px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
      <a class="btn" href="index.php">Return Home</a>
      <a class="btn" href="profile.php">View Your Bookings</a>
    </div>
  </div>
  <?php if ($emailStatus === 'sent'): ?>
    <p class="muted" style="text-align:center; margin-top:14px;">A confirmation email has been sent to your address.</p>
  <?php elseif ($emailStatus === 'failed'): ?>
    <p class="muted" style="text-align:center; margin-top:14px;">We could not send the confirmation email. Your booking is confirmed. Please contact support if you need assistance.</p>
  <?php else: ?>
    <p class="muted" style="text-align:center; margin-top:14px;">A confirmation email will be sent shortly.</p>
  <?php endif; ?>
</section>


</body>
</html>
