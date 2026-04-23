<?php
require_once '../config/config.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Danh mục</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container { max-width: 900px; padding: 2rem; margin-top: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--surface-border); }
        th { color: var(--primary); font-weight: 600; }
        td { color: var(--text-main); }
        .action-link { color: #818CF8; text-decoration: none; margin-right: 10px; }
        .action-link.delete { color: var(--error); }
    </style>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>Danh Mục Sản Phẩm</h2>
            <a href="add.php" class="btn" style="width: auto; padding: 0.5rem 1rem;">+ Thêm mới</a>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['name']) ?></td>
                <td><?= htmlspecialchars($cat['description']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $cat['id'] ?>" class="action-link">Sửa</a>
                    <a href="delete.php?id=<?= $cat['id'] ?>" class="action-link delete" onclick="return confirm('Bạn có chắc chắn xoá danh mục này cùng với toàn bộ sản phẩm thuộc danh mục?');">Xoá</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="links">
            <a href="../pages/dashboard.php">Quay lại Dashboard</a> | 
            <a href="../products/index.php">Quản lý Sản phẩm</a>
        </div>
    </div>
</body>
</html>
