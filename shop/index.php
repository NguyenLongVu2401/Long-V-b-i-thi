
<?php
require_once 'config/database.php';
require_once 'controllers/ProductController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new ProductController($db);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $controller->add();
        break;

    case 'delete':
        $controller->delete();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}
