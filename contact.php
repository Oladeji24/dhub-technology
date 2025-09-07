<?php
// Basic contact form handler
// - Sends email to DHUB inbox
// - Uses site-themed confirmation page on success
// - Performs simple validation and sanitization

// Configuration
$to = 'contactus@dhubstech.com.ng';
$siteName = 'DHUB TECHNOLOGIES LTD';
$fromAddress = $to; // Use your inbox as From to avoid spoofing issues

function sanitize_input($value) {
    $value = trim($value);
    $value = str_replace(["\r", "\n"], ' ', $value); // prevent header injection
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}

// Collect and sanitize
$name    = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
$email   = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate
$errors = [];
if ($name === '') { $errors[] = 'Name is required.'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'A valid email is required.'; }
if ($subject === '') { $errors[] = 'Subject is required.'; }
if ($message === '') { $errors[] = 'Message is required.'; }

if (!empty($errors)) {
    // Redirect back with a simple error flag (avoid exposing details in URL)
    header('Location: contact.html?error=1');
    exit;
}

// Compose email
$emailSubject = $subject;
$body  = "You received a new message from the website contact form." . "\n\n";
$body .= "Name: " . $name . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Subject: " . $subject . "\n\n";
$body .= "Message:\n" . $message . "\n";

$headers = [];
$headers[] = 'From: ' . $siteName . ' <' . $fromAddress . '>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

// Send
$sent = @mail($to, $emailSubject, $body, implode("\r\n", $headers));

if ($sent) {
    header('Location: confirmation.html');
    exit;
} else {
    // If mail fails, still keep UX smooth but add a flag to notify
    header('Location: contact.html?error=1');
    exit;
}
