
<?php
class Product {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($category_id = '') {
        $sql = "SELECT products.*, categories.name AS category_name
                FROM products
                INNER JOIN categories
                ON products.category_id = categories.id";

        if ($category_id !== '') {
            $sql .= " WHERE products.category_id = :category_id";
        }

        $sql .= " ORDER BY products.id DESC";

        $stmt = $this->conn->prepare($sql);

        if ($category_id !== '') {
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        }

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function add($name, $price, $quantity, $category_id) {
        $sql = "INSERT INTO products
                (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':quantity' => $quantity,
            ':category_id' => $category_id
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
