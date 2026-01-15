<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

require_login();

$user = current_user();
$conn = db();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);

    if ($productId > 0) {
        if ($action === 'add') {
            $stmt = $conn->prepare('INSERT INTO wishlist_items (user_id, product_id, qty) VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE qty = qty + 1');
            $stmt->bind_param('ii', $user['id'], $productId);
            $stmt->execute();
            $stmt->close();
            $message = 'Товар добавлен в список покупок.';
        }
        if ($action === 'remove') {
            $stmt = $conn->prepare('DELETE FROM wishlist_items WHERE user_id = ? AND product_id = ?');
            $stmt->bind_param('ii', $user['id'], $productId);
            $stmt->execute();
            $stmt->close();
            $message = 'Товар удален из списка.';
        }
    }
}

$stmt = $conn->prepare('SELECT w.product_id, w.qty, p.title, p.price, p.main_image FROM wishlist_items w JOIN products p ON p.id = w.product_id WHERE w.user_id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

render_header('Список покупок — GameShop');
?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Список покупок</h2>
            <p>Добавляйте интересные игры и формируйте свой список.</p>
        </div>
        <?php if ($message): ?>
            <div class="notice success"><?php echo e($message); ?></div>
        <?php endif; ?>
        <?php if (empty($items)): ?>
            <div class="notice">Список пуст. Перейдите в <a href="shop.php">каталог</a> и добавьте товары.</div>
        <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach ($items as $item): ?>
                    <div class="wishlist-card">
                        <img src="<?php echo e($item['main_image'] ?: asset('img/products/placeholder.svg')); ?>" alt="<?php echo e($item['title']); ?>">
                        <div>
                            <h3><?php echo e($item['title']); ?></h3>
                            <div class="muted">Количество: <?php echo (int)$item['qty']; ?></div>
                            <div class="price"><?php echo format_price($item['price']); ?></div>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo (int)$item['product_id']; ?>">
                                <button class="btn outline" type="submit">Убрать</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
render_footer();
