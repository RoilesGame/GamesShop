<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

$conn = db();
$stmt = $conn->prepare('SELECT id, title, short_desc, price, main_image FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 6');
$stmt->execute();
$result = $stmt->get_result();
$featured = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

render_header('GameShop — магазин видеоигр', 'home');
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-content">
            <h1>Новый уровень покупок видеоигр</h1>
            <p>GameShop — это место, где вы находите новинки, редкие коллекционные издания и цифровые хиты по честной цене.</p>
            <div class="hero-actions">
                <a class="btn" href="shop.php">Перейти в магазин</a>
                <a class="btn outline" href="#about">Узнать больше</a>
            </div>
        </div>
        <div class="hero-slider" data-slider>
            <div class="slide is-active">
                <span class="slide-tag">Скидки недели</span>
                <h3>До -40% на хиты прошлого года</h3>
                <p>Соберите коллекцию легендарных проектов с выгодой.</p>
            </div>
            <div class="slide">
                <span class="slide-tag">Новинки</span>
                <h3>Свежие релизы уже на полках</h3>
                <p>Следим за выходом игр и первыми получаем лучшие из них.</p>
            </div>
            <div class="slide">
                <span class="slide-tag">Коллекции</span>
                <h3>Лимитированные издания</h3>
                <p>Фигурки, артбуки и бонусы для настоящих фанатов.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="about">
    <div class="container">
        <div class="section-head">
            <h2>О магазине</h2>
            <p>Мы работаем с крупными издателями и инди-студиями, чтобы на витрине были игры для каждого жанра и настроения.</p>
        </div>
        <div class="features">
            <div class="feature-card">
                <h3>Проверенные поставки</h3>
                <p>Только официальные ключи и лицензии. Никаких серых копий.</p>
            </div>
            <div class="feature-card">
                <h3>Командные рекомендации</h3>
                <p>Собираем подборки по отзывам нашей команды и игрового сообщества.</p>
            </div>
            <div class="feature-card">
                <h3>Поддержка 7 дней в неделю</h3>
                <p>Отвечаем на вопросы, помогаем выбрать платформу и издание.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="highlights">
    <div class="container">
        <div class="section-head">
            <h2>Новые поступления</h2>
            <p>Свежие позиции из базы данных. Обновляем подборку каждый день.</p>
        </div>
        <div class="product-grid">
            <?php if (empty($featured)): ?>
                <p>Пока нет товаров. Добавьте записи в базу данных.</p>
            <?php else: ?>
                <?php foreach ($featured as $product): ?>
                    <article class="product-card">
                        <img src="<?php echo e($product['main_image'] ?: asset('img/products/placeholder.svg')); ?>" alt="<?php echo e($product['title']); ?>">
                        <h3><?php echo e($product['title']); ?></h3>
                        <p><?php echo e($product['short_desc']); ?></p>
                        <div class="product-meta">
                            <span class="price"><?php echo format_price($product['price']); ?></span>
                            <a class="btn small" href="product.php?id=<?php echo (int)$product['id']; ?>">Подробнее</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
render_footer();
