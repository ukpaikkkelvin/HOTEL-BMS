<?php
function send_booking_confirmation($conn, $payload)
{
    $toEmail = $payload['email'];
    $toName = $payload['name'];
    $bookingId = (int)$payload['booking_id'];
    $roomType = $payload['room_type'];
    $roomNumber = $payload['room_number'];
    $checkIn = $payload['check_in'];
    $checkOut = $payload['check_out'];
    $total = $payload['total'];
    $confirmNumber = $payload['confirmation_number'];
    $special = isset($payload['special_requests']) ? $payload['special_requests'] : '';

    $fromEmail = 'no-reply@bluewavehotel.example';
    $supportEmail = 'support@bluewavehotel.example';
    $subject = 'Your Booking is Confirmed: ' . $confirmNumber;

    $text = "Hello {$toName},\n\n" .
        "Your booking has been confirmed.\n\n" .
        "Confirmation: {$confirmNumber}\n" .
        "Room: {$roomType} (Number: #{$roomNumber})\n" .
        "Check-in: {$checkIn}\n" .
        "Check-out: {$checkOut}\n" .
        "Total: ₦" . number_format((float)$total) . "\n" .
        ($special ? ("Special requests: " . $special . "\n") : "") .
        "\nCancellation Policy: Free cancellation up to 48 hours before check-in. Late cancellations may incur one night's charge.\n" .
        "\nIf you need assistance, contact us at {$supportEmail}.\n\n" .
        "BlueSky Hotel\n123 Marina Road, Lagos, Nigeria\n";

    $logoUrl = 'https://raw.githubusercontent.com/ukpaikkkelvin/HOTEL-BMS/main/assets/images/gibson.png';
    $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<style>body{margin:0;padding:0;background:#f5f7fb;color:#222;font-family:Poppins,Arial,sans-serif} .wrapper{max-width:640px;margin:0 auto;padding:20px} .card{background:#fff;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.06);overflow:hidden} .header{background:#0047ab;color:#fff;padding:18px;text-align:center} .brand{display:flex;align-items:center;gap:10px;justify-content:center} .brand img{height:36px;width:auto} .content{padding:22px} .h1{margin:0 0 6px;font-size:22px;color:#0047ab;font-weight:600} .muted{color:#555} .summary{margin:14px 0 6px} .summary table{width:100%;border-collapse:collapse} .summary td{padding:8px;border-bottom:1px solid #eee} .cta{margin-top:16px} .cta a{display:inline-block;background:#0047ab;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} .footer{padding:14px;text-align:center;color:#666;font-size:12px} @media(max-width:480px){.content{padding:16px}.h1{font-size:20px}}</style></head><body>'
        . '<div class="wrapper"><div class="card"><div class="header"><div class="brand"><img src="' . $logoUrl . '" alt="BlueSky Hotel"><div>BlueSky Hotel</div></div></div>'
        . '<div class="content"><div class="h1">Booking Confirmed</div><p class="muted">Hello ' . htmlspecialchars($toName) . ',</p>'
        . '<p>Thank you for choosing BlueSky Hotel. Your reservation has been confirmed.</p>'
        . '<div class="summary"><table>'
        . '<tr><td>Confirmation</td><td><strong>' . htmlspecialchars($confirmNumber) . '</strong></td></tr>'
        . '<tr><td>Room</td><td>' . htmlspecialchars($roomType) . ' (Number: #' . htmlspecialchars((string)$roomNumber) . ')</td></tr>'
        . '<tr><td>Check-in</td><td>' . htmlspecialchars($checkIn) . '</td></tr>'
        . '<tr><td>Check-out</td><td>' . htmlspecialchars($checkOut) . '</td></tr>'
        . '<tr><td>Total</td><td><strong>₦' . htmlspecialchars(number_format((float)$total)) . '</strong></td></tr>'
        . ($special ? ('<tr><td>Special Requests</td><td>' . nl2br(htmlspecialchars($special)) . '</td></tr>') : '')
        . '</table></div>'
        . '<p class="muted">Cancellation Policy: Free cancellation up to 48 hours before check-in. Late cancellations may incur one night\'s charge. To cancel, reply to this email or contact support.</p>'
        . '<div class="cta"><a href="https://github.com/ukpaikkkelvin/HOTEL-BMS" target="_blank" rel="noopener">Manage Your Booking</a></div>'
        . '</div><div class="footer">BlueSky Hotel • 123 Marina Road, Lagos, Nigeria • ' . $supportEmail . '<br/>This is a transactional email related to your booking.</div></div></div>'
        . '</body></html>';

    $boundary = 'bms-' . bin2hex(random_bytes(12));
    $headers = '';
    $headers .= 'From: BlueSky Hotel <' . $fromEmail . ">\r\n";
    $headers .= 'Reply-To: ' . $supportEmail . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= 'Content-Type: multipart/alternative; boundary="' . $boundary . '"' . "\r\n";

    $body = '';
    $body .= '--' . $boundary . "\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $body .= $text . "\r\n";
    $body .= '--' . $boundary . "\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $body .= $html . "\r\n";
    $body .= '--' . $boundary . '--';

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS email_logs (id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT, recipient_email VARCHAR(255), recipient_name VARCHAR(255), subject VARCHAR(255), body_text LONGTEXT, body_html LONGTEXT, status VARCHAR(16), error TEXT, meta TEXT, sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

    $sent = @mail($toEmail, $subject, $body, $headers);
    $status = $sent ? 'SENT' : 'FAILED';
    $error = $sent ? '' : 'mail() returned false';

    $meta = json_encode([
        'room_type' => $roomType,
        'room_number' => $roomNumber,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'total' => $total,
        'confirmation_number' => $confirmNumber,
        'special_requests' => $special,
    ]);

    $stmt = $conn->prepare("INSERT INTO email_logs (booking_id, recipient_email, recipient_name, subject, body_text, body_html, status, error, meta) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('issssssss', $bookingId, $toEmail, $toName, $subject, $text, $html, $status, $error, $meta);
    $stmt->execute();
    $stmt->close();

    return ['success' => (bool)$sent, 'error' => $error];
}
?>
