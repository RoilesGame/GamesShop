<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

$conn = db();
$sql = 'SELECT p.id, p.title, p.short_desc, p.price, p.main_image, c.name AS category
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1
        ORDER BY p.created_at DESC';
$result = $conn->query($sql);
$products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

render_header('Магазин — GameShop', 'shop');
?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Каталог видеоигр</h2>
            <p>Смотрите весь ассортимент в табличном виде. Для подробностей нажмите на товар.</p>
        </div>
        <div class="table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Игра</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="4">Товары не найдены. Заполните таблицу products.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <img src="<?php echo e($product['main_image'] ?: asset('img/products/placeholder.svg')); ?>" alt="<?php echo e($product['title']); ?>">
                                        <div>
                                            <strong><?php echo e($product['title']); ?></strong>
                                            <div class="muted"><?php echo e($product['category'] ?: 'Без категории'); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($product['short_desc']); ?></td>
                                <td class="price"><?php echo format_price($product['price']); ?></td>
                                <td><a class="btn small" href="product.php?id=<?php echo (int)$product['id']; ?>">Подробнее</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
render_footer();
