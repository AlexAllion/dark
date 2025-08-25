<?
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Product.php';
$dbConfig = require __DIR__ . '/config/database.php';
$db = new Database($dbConfig);
$productManager = new Product($db);

$product = null;
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']); 
    $product = $productManager->getProductDetails($product_id);
    if ($product) {
        $pageTitle = htmlspecialchars($product['product_name']);
    }
}

include_once __DIR__ . '/includes/header.php';
?>

<?if ($product): ?>
    <h1><?= htmlspecialchars($product['product_name']) ?></h1>
    <p>Цена: <?= number_format($product['price'], 2, ',', ' ') ?> руб.</p>
    <p>Год выпуска: <?= htmlspecialchars($product['year']) ?></p>
    <p>Коллекция: <?= htmlspecialchars($product['collection_name']) ?></p>

    <a href="/" class="back-link">Вернуться к списку товаров</a>
<?else: ?>
    <h1>Товар не найден.</h1>
    <p>Запрашиваемый товар не существует или его ID некорректен.</p>
    <a href="/" class="back-link">Вернуться к списку товаров</a>
<?endif; ?>

<?
$db->close();
include_once __DIR__ . '/includes/footer.php';
?>
