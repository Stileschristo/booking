<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer (adjust path if needed)
require 'vendor/autoload.php';   // If using Composer
// OR if you manually downloaded PHPMailer:
// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // ========== SERVER SETTINGS - CHANGE THESE ==========
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';           // Or your hosting SMTP (e.g. smtp.hostinger.com)
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yourclient@gmail.com';     // ← Your client's email (or SMTP username)
    $mail->Password   = 'your-app-password-here';   // ← Use App Password if Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('noreply@yourdomain.com', 'Booking System');   // Change to a proper from address
    $mail->addAddress('cristijesseeevents@gmail.com');            // ← Client's real email where requests go
    $mail->addReplyTo($_POST['email'], $_POST['name']);           // So client can reply directly

    // Content
    $mail->isHTML(true);
    $mail->Subject = htmlspecialchars($_POST['subject'] ?? 'New Booking Request');

    // Beautiful HTML Email Body
    $body = "
    <h2>New Booking Request</h2>
    <p><strong>Meeting Type:</strong> " . htmlspecialchars($_POST['meeting_type'] ?? 'Audio Meeting') . "</p>
    <p><strong>Name:</strong> " . htmlspecialchars($_POST['name']) . "</p>
    <p><strong>Email:</strong> " . htmlspecialchars($_POST['email']) . "</p>
    <p><strong>Phone:</strong> " . htmlspecialchars($_POST['phone'] ?? 'Not provided') . "</p>
    <p><strong>Preferred Date & Time:</strong> " . htmlspecialchars($_POST['preferred_time'] ?? 'Not specified') . "</p>
    <hr>
    <p><strong>Message:</strong></p>
    <p>" . nl2br(htmlspecialchars($_POST['message'] ?? '')) . "</p>
    <br>
    <small>This request was sent from the booking website.</small>
    ";

    $mail->Body    = $body;
    $mail->AltBody = strip_tags(str_replace(['<br>', '<hr>'], "\n\n", $body));

    $mail->send();

    // Success message (you can redirect or show nice message)
    echo "<h2 style='text-align:center; color:green; margin-top:50px;'>✓ Booking request sent successfully!<br>Your client will reply soon.</h2>";
    echo "<p style='text-align:center;'><a href='index.html' style='color:purple;'>← Back to Booking Page</a></p>";

} catch (Exception $e) {
    echo "<h2 style='text-align:center; color:red;'>Sorry, something went wrong.</h2>";
    echo "<p style='text-align:center;'>Error: " . $mail->ErrorInfo . "</p>";
    echo "<p style='text-align:center;'><a href='javascript:history.back()'>← Go Back</a></p>";
}
?>