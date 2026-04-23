<?php include "db.php"; ?>
<?php
$id = (int)$_GET["id"];
$result = $conn->query("SELECT * FROM users WHERE id = $id");
$user = $result->fetch_assoc();

if (!$user) {
    die("Không tìm thấy người dùng!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST["username"]);
    $email = $conn->real_escape_string($_POST["email"]);
    
    // Nếu có nhập mật khẩu mới thì update luôn
    if (!empty($_POST["password"])) {
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET username='$username', email='$email' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Lỗi: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa người dùng</title>
    <link rel="stylesheet" href="../css/style.css">
    <style> .container { max-width: 600px; padding: 2rem; margin-top: 2rem; } </style>
</head>
<body>
    <div class="container">
        <h2>Cập Nhật Người Dùng</h2>
        <?php if (!empty($error)) echo "<div class='alert error'>$error</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Tên (Username)</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu (Để trống nếu không muốn đổi)</label>
                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu mới...">
            </div>
            <button type="submit" class="btn">Cập Nhật Dữ Liệu</button>
        </form>
        <div class="links"><a href="index.php">Quay lại danh sách</a></div>
    </div>
</body>
</html>
