<?php
// Load PHPMailer (old version has these files)
require 'PHPMailer/class.phpmailer.php';
require 'PHPMailer/class.smtp.php';

$mail = new PHPMailer();
$mail->isSMTP();
$mail->SMTPAuth   = true;
$mail->Host       = 'smtp.gmail.com';

// === TRY TLS on port 587 ===
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

// Gmail account & App Password
$mail->Username   = 'habeebjaffer3883@gmail.com';   // your Gmail
$mail->Password   = 'ztfvqnefxvmqovrs';             // App password (no spaces)

// Sender & Recipient
$mail->setFrom('habeebjaffer3883@gmail.com', 'Test From PHPMailer');
$mail->addAddress('habeebjaffer3883@gmail.com'); // sending to yourself

// Mail Content
$mail->Subject = 'PHPMailer SMTP Test';
$mail->Body    = 'If you see this, PHPMailer is working with Gmail SMTP!';
$mail->AltBody = 'Plain text version of the message';

// Debugging
$mail->SMTPDebug  = 2;  
$mail->Debugoutput = 'html';

if(!$mail->send()) {
    echo "<h3 style='color:red;'>Mailer Error: " . htmlspecialchars($mail->ErrorInfo) . "</h3>";
} else {
    echo "<h3 style='color:green;'>Message sent successfully! Check your Gmail inbox.</h3>";
}
?>