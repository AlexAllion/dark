<?
class Product
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Получает все товары, сгруппированные по коллекциям.
     *
     * @return array Ассоциативный массив коллекций и их товаров.
     */
    public function getAllProductsGroupedByCollections()
    {
        $sql = "SELECT c.name as collection_name, p.id as product_id, p.name as product_name, p.price, p.year
                FROM collections c
                JOIN products p ON c.id = p.collection_id
                ORDER BY c.name, p.name"; // Добавил сортировку для порядка

        $result = $this->db->query($sql);
        $collections = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $collections[$row['collection_name']][] = [
                    'id' => $row['product_id'],
                    'name' => $row['product_name'],
                    'price' => $row['price'],
                    'year' => $row['year'] // Добавим год
                ];
            }
        }
        return $collections;
    }

    /**
     * Получает детальную информацию о конкретном продукте.
     *
     * @param int $productId ID продукта.
     * @return array|null Ассоциативный массив с данными продукта или null, если не найден.
     */
    public function getProductDetails($productId)
    {
        $sql = "SELECT p.name as product_name, p.price, p.year, c.name as collection_name
                FROM products p
                JOIN collections c ON p.collection_id = c.id
                WHERE p.id = ?";

        $result = $this->db->query($sql, "i", $productId);

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
?>