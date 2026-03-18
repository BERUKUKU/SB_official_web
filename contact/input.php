<?php
session_start();

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$errors = $_SESSION['contact_errors'] ?? [];
$values = $_SESSION['contact_values'] ?? [];
$_SESSION['contact_errors'] = [];
$_SESSION['contact_values'] = [];

$token = bin2hex(random_bytes(16));
$_SESSION['contact_token'] = $token;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ | SWEET BASIL SG HOLDINGS</title>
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
                <h1 class="page-title">CONTACT</h1>
                <p class="page-subtitle">お問い合わせ</p>
                <p class="page-note">通常2営業日以内にご返信します。</p>
            </div>
            <div class="form-card">
                <p class="form-lead">フォームに必要事項をご入力ください。内容を確認のうえ、担当者よりご連絡いたします。</p>
                <?php if (!empty($errors)) : ?>
                    <div class="error-list">
                        <ul>
                            <?php foreach ($errors as $error) : ?>
                                <li><?php echo h($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form action="confirm.php" method="post">
                    <input type="hidden" name="token" value="<?php echo h($token); ?>">
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label" for="name">お名前 *</label>
                            <input class="form-input" type="text" id="name" name="name" value="<?php echo h($values['name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="company">会社名</label>
                            <input class="form-input" type="text" id="company" name="company" value="<?php echo h($values['company'] ?? ''); ?>">
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="email">メールアドレス *</label>
                            <input class="form-input" type="email" id="email" name="email" value="<?php echo h($values['email'] ?? ''); ?>" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label" for="phone">電話番号</label>
                            <input class="form-input" type="tel" id="phone" name="phone" value="<?php echo h($values['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-field full">
                            <label class="form-label" for="subject">件名</label>
                            <input class="form-input" type="text" id="subject" name="subject" value="<?php echo h($values['subject'] ?? ''); ?>">
                        </div>
                        <div class="form-field full">
                            <label class="form-label" for="message">お問い合わせ内容 *</label>
                            <textarea class="form-textarea" id="message" name="message" required><?php echo h($values['message'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-field full consent">
                            <label class="form-label">
                                <input type="checkbox" name="agree" value="1" <?php echo !empty($values['agree']) ? 'checked' : ''; ?> required>
                                個人情報の取り扱いに同意します。
                            </label>
                            <p class="form-note">送信いただいた情報はお問い合わせ対応のみに利用します。</p>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a href="../index.html" class="button-secondary">戻る</a>
                        <button class="button-primary" type="submit">内容を確認する</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
