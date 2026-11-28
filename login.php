<?php
include 'config.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;
        
        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng Nhập - Pet Shop</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #fffbeb;">
  <div style="background: white; padding: 30px; border-radius: 12px; border: 1.5px solid #fde68a; box-shadow: 0 4px 15px rgba(217, 119, 6, 0.1); width: 100%; max-width: 400px;">
    <h2 style="text-align: center; border: none; margin-bottom: 20px; color: #d97706;">🐾 Đăng Nhập Pet Shop</h2>
    
    <?php if (!empty($error)) { echo "<p style='color: #ef4444; font-size: 13px; margin-bottom: 15px; text-align: center; font-weight: bold;'>$error</p>"; } ?>
    
    <form method="POST" action="">
      <div style="margin-bottom: 15px;">
        <label style="display: block; font-size: 14px; margin-bottom: 5px; font-weight: 600; color: #78350f;">Tên tài khoản</label>
        <input type="text" name="username" required style="width: 100%; padding: 10px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 20px;">
        <label style="display: block; font-size: 14px; margin-bottom: 5px; font-weight: 600; color: #78350f;">Mật khẩu</label>
        <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <button type="submit" style="width: 100%; background: #d97706; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s;">Đăng Nhập</button>
    </form>
    
    <div style="text-align: center; margin-top: 15px; font-size: 13px; display: flex; justify-content: space-between;">
      <a href="register.php" style="color: #d97706; text-decoration: none; font-weight: bold;">Chưa có tài khoản? Đăng ký</a>
      <a href="index.php" style="color: #666; text-decoration: none;">← Về trang chủ</a>
    </div>
  </div>
</body>
</html>