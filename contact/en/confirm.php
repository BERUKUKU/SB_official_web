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
    $_SESSION['contact_errors_en'] = ['Your session has expired. Please re-enter your details.'];
    header('Location: input.php');
    exit;
}

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'company' => trim($_POST['company'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
    'subject' => trim($_POST['subject'] ?? ''),
    'message' => trim($_POST['message'] ?? ''),
    'agree' => $_POST['agree'] ?? ''
];

$errors = [];
if ($data['name'] === '') {
    $errors[] = 'Please enter your name.';
}
if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($data['message'] === '') {
    $errors[] = 'Please enter your message.';
}
if ($data['agree'] !== '1') {
    $errors[] = 'Please agree to the handling of personal information.';
}

if (!empty($errors)) {
    $_SESSION['contact_errors_en'] = $errors;
    $_SESSION['contact_values_en'] = $data;
    header('Location: input.php');
    exit;
}

$_SESSION['contact_values_en'] = $data;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm | SWEET BASIL SG HOLDINGS</title>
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
                <h1 class="page-title">CONFIRM</h1>
                <p class="page-subtitle">Review</p>
                <p class="page-note">We typically respond within 2 business days.</p>
            </div>
            <div class="form-card">
                <p class="form-lead">Please confirm the details below and click "Send".</p>
                <table class="confirm-table">
                    <tr>
                        <th>Name</th>
                        <td><?php echo h($data['name']); ?></td>
                    </tr>
                    <tr>
                        <th>Company</th>
                        <td><?php echo h($data['company']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo h($data['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td><?php echo h($data['phone']); ?></td>
                    </tr>
                    <tr>
                        <th>Subject</th>
                        <td><?php echo h($data['subject']); ?></td>
                    </tr>
                    <tr>
                        <th>Message</th>
                        <td><?php echo nl2br(h($data['message'])); ?></td>
                    </tr>
                </table>
                <form action="complete.php" method="post" class="form-actions">
                    <input type="hidden" name="token" value="<?php echo h($token); ?>">
                    <button type="button" class="button-secondary" onclick="history.back()">Edit</button>
                    <button type="submit" class="button-primary">Send</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
