<?php include "db.php"; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST["username"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Mã hóa password
    
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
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
    <title>Thêm mới người dùng</title>
    <link rel="stylesheet" href="../css/style.css">
    <style> .container { max-width: 600px; padding: 2rem; margin-top: 2rem; } </style>
</head>
<body>
    <div class="container">
        <h2>Thêm Người Dùng</h2>
        <?php if (!empty($error)) echo "<div class='alert error'>$error</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" class="form-control" placeholder="Tên (Username)" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
            </div>
            <button type="submit" class="btn">Thêm Mới</button>
        </form>
        <div class="links"><a href="index.php">Quay lại danh sách</a></div>
    </div>
</body>
</html>
