<?
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Product.php';
$pageTitle = 'Каталог товаров';
include_once __DIR__ . '/includes/header.php';
$dbConfig = require __DIR__ . '/config/database.php'; 
$db = new Database($dbConfig);
$productManager = new Product($db);
$collections = $productManager->getAllProductsGroupedByCollections();
$db->close();
?>

<h1>Все товары по коллекциям</h1>

<?if (empty($collections)): ?>
    <p>Товары не найдены.</p>
<?else: ?>
    <? foreach ($collections as $collectionName => $products): ?>
        <div class="collection-group">
            <h2 class="collection-name"><?= htmlspecialchars($collectionName) ?></h2>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <h3>
                            <a href="product.php?id=<?= htmlspecialchars($product['id']) ?>">
                                <?= htmlspecialchars($product['name']) ?>
                            </a>
                        </h3>
                        <p>Цена: <?= number_format($product['price'], 2, ',', ' ') ?> руб.</p>
                        <p>Год: <?= htmlspecialchars($product['year']) ?></p>
                    </div>
                <? endforeach; ?>
            </div>
        </div>
    <? endforeach; ?>
<? endif; ?>
<?
include_once __DIR__ . '/includes/footer.php';
?>
