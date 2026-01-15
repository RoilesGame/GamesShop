<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$conn = db();

$stmt = $conn->prepare('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.is_active = 1 LIMIT 1');
$stmt->bind_param('i', $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

$specs = [];
$images = [];

if ($product) {
    $stmt = $conn->prepare('SELECT spec_key, spec_value FROM product_specs WHERE product_id = ? ORDER BY spec_key');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $specs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $conn->prepare('SELECT image_path FROM product_images WHERE product_id = ? ORDER BY sort_order');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

render_header('Товар — GameShop', 'shop');
?>
<section class="section">
    <div class="container">
        <?php if (!$product): ?>
            <div class="notice">Товар не найден. Проверьте ссылку.</div>
        <?php else: ?>
            <div class="product-detail">
                <div class="product-gallery">
                    <img class="main-image" src="<?php echo e($product['main_image'] ?: asset('img/products/placeholder.svg')); ?>" alt="<?php echo e($product['title']); ?>">
                    <?php if (!empty($images)): ?>
                        <div class="thumbs">
                            <?php foreach ($images as $img): ?>
                                <img src="<?php echo e($img['image_path']); ?>" alt="Доп. изображение">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h2><?php echo e($product['title']); ?></h2>
                    <p class="muted"><?php echo e($product['category'] ?: 'Без категории'); ?></p>
                    <p><?php echo nl2br(e($product['description'])); ?></p>
                    <div class="price"><?php echo format_price($product['price']); ?></div>
                    <div class="stock">В наличии: <?php echo (int)$product['stock_qty']; ?> шт.</div>
                    <?php if (is_logged_in()): ?>
                        <form method="post" action="wishlist.php" class="inline-form">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                            <button class="btn" type="submit">Добавить в список покупок</button>
                        </form>
                    <?php else: ?>
                        <p class="notice">Войдите, чтобы добавлять товары в список покупок.</p>
                        <a class="btn" href="login.php">Войти</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="specs">
                <h3>Характеристики</h3>
                <?php if (empty($specs)): ?>
                    <p>Характеристики пока не добавлены.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($specs as $spec): ?>
                            <li><strong><?php echo e($spec['spec_key']); ?>:</strong> <?php echo e($spec['spec_value']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
render_footer();
