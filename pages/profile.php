<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $avatar = $user['avatar']; // Giữ định dạng avatar cũ mặc định

    // Xử lý upload avatar file
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['avatar']['type'], $allowed_types)) {
            $filename = time() . '_' . basename($_FILES['avatar']['name']);
            $target_dir = "../uploads/avatars/";
            // Ràng buộc tạo thư mục nếu chưa tồn tại
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_dir . $filename)) {
                $avatar = $filename; // Đổi avatar thành tên mới
            } else {
                $error = "Lỗi khi upload ảnh đại diện vào thư mục!";
            }
        } else {
            $error = "Chỉ chấp nhận file ảnh chuẩn JPG, PNG, GIF, WebP.";
        }
    }

    if (empty($error)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=?, avatar=? WHERE id=?");
            if ($update_stmt->execute([$username, $email, $hashed_password, $avatar, $user_id])) {
                $success = "Cập nhật thành công!";
            } else {
                $error = "Có lỗi xảy ra khi lưu vào CSDL!";
            }
        } else {
            $update_stmt = $pdo->prepare("UPDATE users SET username=?, email=?, avatar=? WHERE id=?");
            if ($update_stmt->execute([$username, $email, $avatar, $user_id])) {
                $success = "Cập nhật thành công!";
            } else {
                $error = "Có lỗi xảy ra khi lưu vào CSDL!";
            }
        }
        
        // Refresh session
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        
        // Load lại kết quả mới nhất cho HTML
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ cá nhân</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-card { max-width: 500px; padding: 2.5rem; text-align: left; }
        .avatar-preview { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin: 0 auto 1.5rem; display: block; border: 4px solid var(--primary); box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <div class="container profile-card">
        <h2 style="margin-bottom: 2rem;">Hồ Sơ Của Tôi</h2>
        
        <?php if (!empty($user['avatar'])): ?>
            <img src="../uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="avatar-preview">
        <?php else: ?>
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&size=120&background=random&color=fff&font-size=0.6" alt="Avatar" class="avatar-preview">
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Ảnh đại diện tải lên</label>
                <input type="file" name="avatar" class="form-control" accept="image/*" style="padding: 10px;">
            </div>
            <div class="form-group">
                <label>Tên hiển thị mới</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>">
            </div>
            <div class="form-group">
                <label>Địa chỉ Email</label>
                <input type="text" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
            </div>
            <div class="form-group">
                <label>Mật khẩu (Ghi đè - Để trống nếu không muốn đổi)</label>
                <input type="password" name="password" class="form-control" placeholder="Mật khẩu thay đổi...">
            </div>
            <button type="submit" class="btn" style="margin-top: 1rem;">Lưu Thay Đổi Thông Tin</button>
        </form>

        <div class="links">
            <a href="dashboard.php">Quay lại trang chính Dashboard</a>
        </div>
    </div>
</body>
</html>
