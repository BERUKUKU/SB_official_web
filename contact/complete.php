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
if (empty($token) || empty($_SESSION['contact_token']) || !hash_equals($_SESSION['contact_token'], $token)) {
    header('Location: input.php');
    exit;
}

$data = $_SESSION['contact_values'] ?? [];
if (empty($data)) {
    header('Location: input.php');
    exit;
}

$to = 'reservation@sweetbasil.com';
$subject = $data['subject'] !== '' ? 'お問い合わせ: ' . $data['subject'] : 'お問い合わせ';

$bodyLines = [
    'お名前: ' . $data['name'],
    '会社名: ' . $data['company'],
    'メールアドレス: ' . $data['email'],
    '電話番号: ' . $data['phone'],
    '件名: ' . $data['subject'],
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
    mb_language('Japanese');
    mb_internal_encoding('UTF-8');
    $sent = mb_send_mail($to, $subject, $body, $headerText);
} else {
    $sent = mail($to, $subject, $body, $headerText);
}

unset($_SESSION['contact_values'], $_SESSION['contact_token']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>送信完了 | SWEET BASIL SG HOLDINGS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=20260318">
    <link rel="stylesheet" href="contact.css?v=20260318">
</head>
<body>
    <div class="page-shell">
        <header class="page-header">
            <div class="container">
                <a href="../index.html" class="brand-mark">SWEET BASIL</a>
                <div class="lang-switch" aria-label="言語切り替え">
                    <a class="lang-link active" href="../contact/input.php">JP</a>
                    <span>/</span>
                    <a class="lang-link" href="../contact/en/input.php">EN</a>
                </div>
            </div>
        </header>
        <main class="container">
            <div class="section-header">
                <h1 class="page-title">THANK YOU</h1>
                <p class="page-subtitle">送信完了</p>
                <p class="page-note">通常2営業日以内にご返信します。</p>
            </div>
            <div class="form-card">
                <div class="complete-panel">
                    <h2 class="complete-title">お問い合わせを受け付けました</h2>
                    <p>内容を確認のうえ、担当者よりご連絡します。</p>
                    <p><?php echo $sent ? '送信が完了しました。' : '送信に失敗しました。お手数ですが、メールにてご連絡ください。'; ?></p>
                </div>
                <div class="form-actions">
                    <a href="../index.html" class="button-secondary">ホームへ戻る</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
