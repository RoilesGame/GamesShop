<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }
    if ($password === '') {
        $errors[] = 'Введите пароль.';
    }

    if (!$errors) {
        if (login_user($email, $password)) {
            redirect('index.php');
        }
        $errors[] = 'Неверный email или пароль.';
    }
}

render_header('Вход — GameShop');
?>
<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h2>Вход</h2>
            <?php if (!empty($errors)): ?>
                <div class="notice error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <form method="post" class="form">
                <label>
                    Email
                    <input type="email" name="email" value="<?php echo e($email); ?>" required>
                </label>
                <label>
                    Пароль
                    <input type="password" name="password" required>
                </label>
                <button class="btn" type="submit">Войти</button>
            </form>
            <p class="muted">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </div>
    </div>
</section>
<?php
render_footer();
