<?php
include '../includes/header.php';

$sent = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $message = $_POST['message'] ?? '';

  $recipient = 'support@bluewavehotel.example';
  $subject = 'Contact Message from ' . $name;
  $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8\r\n";
  $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";

  $sent = @mail($recipient, $subject, $body, $headers);
}
?>

<link rel="stylesheet" href="../css/main.css">
<style>
  .contact-wrapper { padding: 120px 20px 100px; max-width: 1100px; margin: 0 auto; }
  .contact-grid { display: grid; gap: 24px; grid-template-columns: 1fr; }
  @media (min-width: 768px) { .contact-grid { grid-template-columns: 2fr 1fr; } }
  .card { background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.06); padding: 24px; }
  .contact-header h2 { font-size: 28px; color: #0047ab; margin-bottom: 6px; }
  .contact-sub { color: #555; margin-bottom: 12px; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  label { font-weight: 600; color: #222; }
  input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #e1e4e8; border-radius: 8px; font-size: 14px; }
  textarea { resize: vertical; }
  .info-item { display: flex; align-items: center; gap: 10px; color: #333; margin: 6px 0; }
  .info-item i { color: #0047ab; }
  .muted { color: #666; }
</style>

<section class="content reveal contact-wrapper">
  <div class="contact-grid">
    <div class="card">
      <div class="contact-header">
        <h2>Contact Us</h2>
        <p class="contact-sub">We’d love to hear from you. Send us a message and we’ll get back to you.</p>
      </div>

      <?php if ($sent !== null): ?>
        <div class="alert <?= $sent ? 'success' : 'error' ?>" role="alert" style="margin: 10px 0 16px;">
          <?= $sent ? 'Your message has been sent.' : 'Unable to send message at this time.' ?>
        </div>
      <?php endif; ?>

      <form method="post" style="display:grid; gap:12px;">
        <div class="form-row">
          <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="John Doe">
          </div>
          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="john@example.com">
          </div>
        </div>
        <div>
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" placeholder="How can we help?"></textarea>
        </div>
        <button type="submit" class="btn primary" style="justify-self:start;">Send Message</button>
      </form>
    </div>

    <aside class="card" aria-label="Contact information">
      <h3 style="margin-bottom: 10px;">Contact Information</h3>
      <p class="muted" style="margin-bottom: 8px;">Reach us directly via any of the channels below.</p>
      <div class="info-item"><i class="fa fa-envelope"></i><span>support@bluewavehotel.example</span></div>
      <div class="info-item"><i class="fa fa-phone"></i><span>+234 800 000 0000</span></div>
      <div class="info-item"><i class="fa fa-map-marker"></i><span>123 Marina Road, Lagos, Nigeria</span></div>
      <hr style="border:none; border-top:1px solid #eee; margin: 12px 0;" />
      <p class="muted">Office hours: Mon–Fri, 9am–6pm WAT</p>
    </aside>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>