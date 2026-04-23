<?php
require_once '../config/config.php';

if (!isset($_GET['id'])) die("ID hợp lệ!");
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) die("Không tìm thấy sản phẩm!");

$cats = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);
    $image = $product['image'];

    if (empty($name) || empty($price) || empty($category_id)) {
        $error = "Vui lòng điền đủ tên, giá và danh mục!";
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $filename = time() . '_' . basename($_FILES['image']['name']);
            $target_dir = "../uploads/products/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $filename)) {
                $image = $filename;
            }
        }

        $update = $pdo->prepare("UPDATE products SET name=?, category_id=?, price=?, image=?, description=? WHERE id=?");
        if ($update->execute([$name, $category_id, $price, $image, $description, $id])) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Có lỗi xảy ra!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản Phẩm</title>
    <link rel="stylesheet" href="../css/style.css">
    <style> .container { max-width: 600px; padding: 2rem; margin-top: 2rem; } textarea, select { background: rgba(15, 23, 42, 0.6); color: var(--text-main); border: 1px solid var(--surface-border); border-radius: 0.75rem; padding: 0.875rem 1rem; width: 100%; font-size: 1rem;} select option { color: #000; } </style>
</head>
<body>
    <div class="container">
        <h2>Cập Nhật Sản Phẩm</h2>
        <?php if (!empty($product['image'])): ?>
            <img src="../uploads/products/<?= htmlspecialchars($product['image']) ?>" style="width:100px; border-radius:10px; display:block; margin: 0 auto 1rem;">
        <?php endif; ?>
        <?php if (!empty($error)) echo "<div class='alert error'>$error</div>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Danh mục</label>
                <select name="category_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($cats as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($product['price']) ?>" required>
            </div>
            <div class="form-group">
                <label>Thay đổi hình ảnh (Để trống nếu giữ nguyên)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label>Mô tả chi tiết</label>
                <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            <button type="submit" class="btn">Lưu Cập Nhật</button>
        </form>
        <div class="links"><a href="index.php">Quay lại danh sách</a></div>
    </div>
</body>
</html>
