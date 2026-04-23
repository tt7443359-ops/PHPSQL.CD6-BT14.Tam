<?php
require_once '../config/config.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    
    if (empty($name)) {
        $error = "Vui lòng nhập tên danh mục!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        if ($stmt->execute([$name, $description])) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Danh mục</title>
    <link rel="stylesheet" href="../css/style.css">
    <style> .container { max-width: 600px; padding: 2rem; margin-top: 2rem; } textarea { background: rgba(15, 23, 42, 0.6); color: var(--text-main); border: 1px solid var(--surface-border); border-radius: 0.75rem; padding: 1rem; width: 100%; min-height: 100px; } </style>
</head>
<body>
    <div class="container">
        <h2>Thêm Danh Mục Mới</h2>
        <?php if (!empty($error)) echo "<div class='alert error'>$error</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Tên danh mục</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Mô tả chi tiết</label>
                <textarea name="description" placeholder="Nhập mô tả danh mục..."></textarea>
            </div>
            <button type="submit" class="btn">Lưu Danh Mục</button>
        </form>
        <div class="links"><a href="index.php">Quay lại danh sách</a></div>
    </div>
</body>
</html>
