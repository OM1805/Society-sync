<?php
require 'mail_config.php';

// Sending a test email to the user's own email address
$to = 'syncsociety33@gmail.com'; 
$subject = 'Test Email from Society Sync';
$body = '<h1>Hello!</h1><p>This is a test email sent using PHPMailer and Gmail SMTP.</p>';

if (sendMail($to, $subject, $body)) {
    echo "Test email sent successfully!";
} else {
    echo "Failed to send test email. Check PHP error logs for details.";
}
?>
