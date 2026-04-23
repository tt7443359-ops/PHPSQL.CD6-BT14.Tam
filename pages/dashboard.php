<?php
require_once '../config/config.php';

// Bắt buộc đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Người dùng');
$email = htmlspecialchars($_SESSION['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng điều khiển - Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container dashboard-container">
        <div class="dashboard-header">
            <h2>Dashboard</h2>
            <div>
                <a href="profile.php" class="custom-logout-btn" style="margin-right: 10px; color: var(--primary); border-color: var(--primary);">Hồ sơ của tôi</a>
                <a href="logout.php" class="custom-logout-btn">Đăng xuất</a>
            </div>
        </div>
        
        <div class="welcome-card">
            <h3>Hi, <?php echo $username; ?>! 🎉</h3>
            <p style="color: var(--text-muted); line-height: 1.6;">
                Email: <strong style="color:var(--text-main)"><?php echo $email; ?></strong>
            </p>
            
            <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 1rem;">
                <a href="../users/index.php" class="btn" style="text-decoration:none;">Quản lý Người dùng</a>
                <a href="../categories/index.php" class="btn" style="text-decoration:none;">Quản lý Danh mục sản phẩm</a>
                <a href="../products/index.php" class="btn" style="text-decoration:none;">Quản lý Sản phẩm</a>
            </div>
        </div>
    </div>
</body>
</html>
