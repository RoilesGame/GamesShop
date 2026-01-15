<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

require_login();

$user = current_user();
$conn = db();
$errors = [];
$success = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($subject === '') {
        $errors[] = 'Введите тему сообщения.';
    }
    if (strlen($message) < 10) {
        $errors[] = 'Сообщение должно содержать не менее 10 символов.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO feedback_messages (user_id, subject, message) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $user['id'], $subject, $message);
        $stmt->execute();
        $stmt->close();
        $success = 'Спасибо! Ваше сообщение отправлено.';
        $subject = '';
        $message = '';
    }
}

render_header('Обратная связь — GameShop');
?>
<section class="section auth-section">
    <div class="container">
        <div class="auth-card wide">
            <h2>Обратная связь</h2>
            <p class="muted">Мы ответим на ваше сообщение в течение рабочего дня.</p>
            <?php if (!empty($errors)): ?>
                <div class="notice error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="notice success"><?php echo e($success); ?></div>
            <?php endif; ?>
            <form method="post" class="form">
                <label>
                    Тема
                    <input type="text" name="subject" value="<?php echo e($subject); ?>" required>
                </label>
                <label>
                    Сообщение
                    <textarea name="message" rows="6" required><?php echo e($message); ?></textarea>
                </label>
                <button class="btn" type="submit">Отправить</button>
            </form>
        </div>
    </div>
</section>
<?php
render_footer();
