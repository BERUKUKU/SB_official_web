<?php
session_start();

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: input.php');
    exit;
}

$token = $_POST['token'] ?? '';
if (empty($token) || empty($_SESSION['contact_token_en']) || !hash_equals($_SESSION['contact_token_en'], $token)) {
    header('Location: input.php');
    exit;
}

$data = $_SESSION['contact_values_en'] ?? [];
if (empty($data)) {
    header('Location: input.php');
    exit;
}

$to = 'reservation@sweetbasil.com';
$subject = $data['subject'] !== '' ? 'Inquiry: ' . $data['subject'] : 'Inquiry';

$bodyLines = [
    'Name: ' . $data['name'],
    'Company: ' . $data['company'],
    'Email: ' . $data['email'],
    'Phone: ' . $data['phone'],
    'Subject: ' . $data['subject'],
    '---',
    $data['message']
];
$body = implode("\n", $bodyLines);

$headers = [];
$headers[] = 'From: reservation@sweetbasil.com';
$headers[] = 'Reply-To: ' . $data['email'];
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headerText = implode("\r\n", $headers);

$sent = false;
if (function_exists('mb_send_mail')) {
    mb_language('English');
    mb_internal_encoding('UTF-8');
    $sent = mb_send_mail($to, $subject, $body, $headerText);
} else {
    $sent = mail($to, $subject, $body, $headerText);
}

unset($_SESSION['contact_values_en'], $_SESSION['contact_token_en']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete | SWEET BASIL SG HOLDINGS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../style.css?v=20260318">
    <link rel="stylesheet" href="../contact.css?v=20260318">
</head>
<body>
    <div class="page-shell">
        <header class="page-header">
            <div class="container">
                <a href="../../index-en.html" class="brand-mark">SWEET BASIL</a>
                <div class="lang-switch" aria-label="Language switch">
                    <a class="lang-link" href="../../contact/input.php">JP</a>
                    <span>/</span>
                    <a class="lang-link active" href="../../contact/en/input.php">EN</a>
                </div>
            </div>
        </header>
        <main class="container">
            <div class="section-header">
                <h1 class="page-title">THANK YOU</h1>
                <p class="page-subtitle">Complete</p>
                <p class="page-note">We typically respond within 2 business days.</p>
            </div>
            <div class="form-card">
                <div class="complete-panel">
                    <h2 class="complete-title">Your inquiry has been received</h2>
                    <p>Our team will review your message and get back to you.</p>
                    <p><?php echo $sent ? 'Your message has been sent successfully.' : 'We could not send your message. Please contact us by email.'; ?></p>
                </div>
                <div class="form-actions">
                    <a href="../../index-en.html" class="button-secondary">Back to Home</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
