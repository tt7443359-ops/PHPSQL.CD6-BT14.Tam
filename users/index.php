<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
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
            <h2>Quản Lý Người Dùng</h2>
            <a href="add.php" class="btn" style="width: auto; padding: 0.5rem 1rem;">+ Thêm mới</a>
        </div>
        <table>
            <tr><th>ID</th><th>Avatar</th><th>Username</th><th>Email</th><th>Ngày tạo</th><th>Hành động</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
            while($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td>
                    <?php if (!empty($row["avatar"])): ?>
                        <img src="../uploads/avatars/<?= htmlspecialchars($row["avatar"]) ?>" width="50" height="50" style="border-radius: 50%; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($row["username"]) ?>&background=random" width="50" height="50" style="border-radius: 50%;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row["username"]) ?></td>
                <td><?= htmlspecialchars($row["email"]) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row["created_at"])) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row["id"] ?>" class="action-link">Sửa</a>
                    <a href="delete.php?id=<?= $row["id"] ?>" class="action-link delete" onclick="return confirm('Xoá người dùng này?')">Xoá</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <div class="links"><a href="../pages/dashboard.php">Về Dashboard chính</a></div>
    </div>
</body>
</html>
