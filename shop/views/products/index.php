
<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-center text-primary mb-4">
        QUẢN LÝ SẢN PHẨM
    </h2>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Thêm sản phẩm mới
        </div>

        <div class="card-body">

            <form action="index.php?action=add" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="Nhập tên sản phẩm" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá sản phẩm</label>
                        <input type="number" name="price" class="form-control"
                               min="0" step="0.01" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số lượng</label>
                        <input type="number" name="quantity" class="form-control"
                               min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Danh mục</label>

                        <select name="category_id" class="form-select" required>
                            <option value="">-- Chọn danh mục --</option>

                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category['id']) ?>">
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Thêm sản phẩm
                </button>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            Danh sách sản phẩm
        </div>

        <div class="card-body">

            <form method="GET" action="index.php" class="row mb-3">

                <input type="hidden" name="action" value="index">

                <div class="col-md-5">
                    <select name="category_id" class="form-select">
                        <option value="">-- Tất cả danh mục --</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>"
                                <?= (string)$category_id === (string)$category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        Lọc sản phẩm
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Làm mới
                    </a>
                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Danh mục</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($products) > 0): ?>

                            <?php foreach ($products as $product): ?>

                                <tr>
                                    <td><?= e($product['id']) ?></td>

                                    <td><?= e($product['name']) ?></td>

                                    <td>
                                        <?= number_format($product['price'], 0, ',', '.') ?> VNĐ
                                    </td>

                                    <td><?= e($product['quantity']) ?></td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= e($product['category_name']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <form action="index.php?action=delete"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">

                                            <input type="hidden" name="id"
                                                   value="<?= e($product['id']) ?>">

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Xóa
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-danger">
                                    Không có sản phẩm nào!
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

</body>
</html>
