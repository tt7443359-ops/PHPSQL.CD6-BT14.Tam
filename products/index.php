<?php
require_once '../config/config.php';

$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container { max-width: 1000px; padding: 2rem; margin-top: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--surface-border); }
        th { color: var(--primary); font-weight: 600; }
        td { color: var(--text-main); }
        .action-link { color: #818CF8; text-decoration: none; margin-right: 10px; }
        .action-link.delete { color: var(--error); }
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--surface-border); }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>Quản Lý Sản Phẩm</h2>
            <a href="add.php" class="btn" style="width: auto; padding: 0.5rem 1rem;">+ Thêm mới</a>
        </div>
        <table>
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($products as $p): ?>
            <tr>
                <td>
                    <?php if (!empty($p['image'])): ?>
                        <img src="../uploads/products/<?= htmlspecialchars($p['image']) ?>" class="product-img">
                    <?php else: ?>
                        <div class="product-img" style="background:#334155; display:flex; align-items:center; justify-content:center; color:#94A3B8; font-size:12px;">Trống</div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category_name']) ?></td>
                <td><?= number_format($p['price'], 0, ',', '.') ?> VNĐ</td>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>" class="action-link">Sửa</a>
                    <a href="delete.php?id=<?= $p['id'] ?>" class="action-link delete" onclick="return confirm('Bạn có chắc chắn xoá sản phẩm này?');">Xoá</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="links">
            <a href="../pages/dashboard.php">Quay lại Dashboard</a> | 
            <a href="../categories/index.php">Quản lý Danh mục</a>
        </div>
    </div>
</body>
</html>
