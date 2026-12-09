
<?php
class Category {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        return $this->conn->query($sql)->fetchAll();
    }
}
