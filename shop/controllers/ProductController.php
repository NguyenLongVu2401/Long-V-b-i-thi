
<?php
require_once 'models/Product.php';
require_once 'models/Category.php';

class ProductController {
    private $product;
    private $category;

    public function __construct($db) {
        $this->product = new Product($db);
        $this->category = new Category($db);
    }

    public function index() {
        $category_id = $_GET['category_id'] ?? '';

        if ($category_id !== '' &&
            (!ctype_digit((string)$category_id) || (int)$category_id <= 0)) {
            $category_id = '';
        }

        $products = $this->product->getAll($category_id);
        $categories = $this->category->getAll();

        require 'views/products/index.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = $_POST['price'] ?? '';
            $quantity = $_POST['quantity'] ?? '';
            $category_id = $_POST['category_id'] ?? '';

            if (
                $name !== '' &&
                is_numeric($price) && $price >= 0 &&
                filter_var($quantity, FILTER_VALIDATE_INT) !== false &&
                $quantity >= 0 &&
                ctype_digit((string)$category_id) &&
                $category_id > 0
            ) {
                $this->product->add(
                    $name,
                    $price,
                    $quantity,
                    $category_id
                );
            }
        }

        header("Location: index.php");
        exit;
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';

            if (ctype_digit((string)$id) && (int)$id > 0) {
                $this->product->delete((int)$id);
            }
        }

        header("Location: index.php");
        exit;
    }
}
