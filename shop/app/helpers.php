<?php
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_price($price): string
{
    return number_format((float)$price, 0, '.', ' ') . ' ₽';
}

function asset(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function render_header(string $title, string $active = ''): void
{
    $user = current_user();
    $isLoggedIn = $user !== null;
    $displayName = $user ? ($user['full_name'] ?: $user['email']) : '';
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e($title); ?></title>
        <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    </head>
    <body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="logo" href="index.php">
                <span class="logo-mark">GS</span>
                <span class="logo-text">GameShop</span>
            </a>
            <nav class="nav">
                <a class="<?php echo $active === 'home' ? 'is-active' : ''; ?>" href="index.php">Главная</a>
                <a class="<?php echo $active === 'shop' ? 'is-active' : ''; ?>" href="shop.php">Магазин</a>
                <a href="index.php#about">О магазине</a>
                <a href="index.php#contacts">Контакты</a>
            </nav>
            <div class="auth">
                <?php if ($isLoggedIn): ?>
                    <span class="auth-user">Привет, <?php echo e($displayName); ?></span>
                    <a href="wishlist.php">Список покупок</a>
                    <a href="feedback.php">Обратная связь</a>
                    <a class="btn small" href="logout.php">Выйти</a>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a class="btn small" href="register.php">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="site-main">
    <?php
}

function render_footer(): void
{
    ?>
    </main>
    <footer class="site-footer" id="contacts">
        <div class="container footer-inner">
            <div>
                <div class="logo footer-logo">
                    <span class="logo-mark">GS</span>
                    <span class="logo-text">GameShop</span>
                </div>
                <p>Магазин видеоигр и коллекционных изданий. Работаем каждый день с 10:00 до 21:00.</p>
            </div>
            <div>
                <h4>Контакты</h4>
                <p>Москва, ул. Геймерская, 12</p>
                <p>+7 (900) 123-45-67</p>
                <p>support@gameshop.ru</p>
            </div>
            <div>
                <h4>Навигация</h4>
                <a href="index.php">Главная</a>
                <a href="shop.php">Каталог</a>
                <a href="feedback.php">Обратная связь</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© <?php echo date('Y'); ?> GameShop. Все права защищены.</span>
            <span>Сделано для рубежного контроля №2.</span>
        </div>
    </footer>
    <script src="<?php echo asset('js/main.js'); ?>"></script>
    </body>
    </html>
    <?php
}
