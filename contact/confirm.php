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
    $_SESSION['contact_errors'] = ['セッションの有効期限が切れました。お手数ですが再入力してください。'];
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
    $errors[] = 'お名前を入力してください。';
}
if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = '正しいメールアドレスを入力してください。';
}
if ($data['message'] === '') {
    $errors[] = 'お問い合わせ内容を入力してください。';
}
if ($data['agree'] !== '1') {
    $errors[] = '個人情報の取り扱いに同意してください。';
}

if (!empty($errors)) {
    $_SESSION['contact_errors'] = $errors;
    $_SESSION['contact_values'] = $data;
    header('Location: input.php');
    exit;
}

$_SESSION['contact_values'] = $data;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>確認 | SWEET BASIL SG HOLDINGS</title>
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
                <h1 class="page-title">CONFIRM</h1>
                <p class="page-subtitle">内容確認</p>
                <p class="page-note">通常2営業日以内にご返信します。</p>
            </div>
            <div class="form-card">
                <p class="form-lead">以下の内容で送信します。よろしければ「送信する」を押してください。</p>
                <table class="confirm-table">
                    <tr>
                        <th>お名前</th>
                        <td><?php echo h($data['name']); ?></td>
                    </tr>
                    <tr>
                        <th>会社名</th>
                        <td><?php echo h($data['company']); ?></td>
                    </tr>
                    <tr>
                        <th>メールアドレス</th>
                        <td><?php echo h($data['email']); ?></td>
                    </tr>
                    <tr>
                        <th>電話番号</th>
                        <td><?php echo h($data['phone']); ?></td>
                    </tr>
                    <tr>
                        <th>件名</th>
                        <td><?php echo h($data['subject']); ?></td>
                    </tr>
                    <tr>
                        <th>お問い合わせ内容</th>
                        <td><?php echo nl2br(h($data['message'])); ?></td>
                    </tr>
                </table>
                <form action="complete.php" method="post" class="form-actions">
                    <input type="hidden" name="token" value="<?php echo h($token); ?>">
                    <button type="button" class="button-secondary" onclick="history.back()">修正する</button>
                    <button type="submit" class="button-primary">送信する</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
