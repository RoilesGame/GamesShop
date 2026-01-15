<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$success = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if ($name === '') {
        $errors[] = 'Введите имя.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не короче 6 символов.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        $result = register_user($email, $password, $name);
        if ($result['ok']) {
            $success = $result['message'];
            $name = $email = '';
        } else {
            $errors[] = $result['message'];
        }
    }
}

render_header('Регистрация — GameShop');
?>
<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h2>Регистрация</h2>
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
                    Имя и фамилия
                    <input type="text" name="full_name" value="<?php echo e($name); ?>" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="<?php echo e($email); ?>" required>
                </label>
                <label>
                    Пароль
                    <input type="password" name="password" required>
                </label>
                <label>
                    Повторите пароль
                    <input type="password" name="password_confirm" required>
                </label>
                <button class="btn" type="submit">Создать аккаунт</button>
            </form>
        </div>
    </div>
</section>
<?php
render_footer();
