<?php
include 'config.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = trim($_POST['password']);
    $role = 'customer'; // Mặc định đăng ký là khách hàng

    $check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Tên đăng nhập hoặc Email đã tồn tại trên hệ thống!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email, phone, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $username, $password, $full_name, $email, $phone, $address, $role);

        if ($stmt->execute()) {
            $success = "Đăng ký thành công! Bạn có thể chuyển sang trang đăng nhập.";
        } else {
            $error = "Đã xảy ra lỗi, vui lòng thử lại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng Ký - Pet Shop</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #fffbeb; padding: 20px;">
  <div style="background: white; padding: 30px; border-radius: 12px; border: 1.5px solid #fde68a; box-shadow: 0 4px 15px rgba(217, 119, 6, 0.1); width: 100%; max-width: 450px;">
    <h2 style="text-align: center; border: none; margin-bottom: 20px; color: #d97706;">🐾 Đăng Ký Tài Khoản</h2>
    
    <?php if (!empty($error)) { echo "<p style='color: #ef4444; font-size: 13px; margin-bottom: 15px; text-align: center; font-weight: bold;'>$error</p>"; } ?>
    <?php if (!empty($success)) { echo "<p style='color: #059669; font-size: 13px; margin-bottom: 15px; text-align: center; font-weight: bold;'>$success</p>"; } ?>
    
    <form method="POST" action="">
      <div style="margin-bottom: 12px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Họ và tên</label>
        <input type="text" name="full_name" required style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 12px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Tên đăng nhập</label>
        <input type="text" name="username" required style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 12px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Email</label>
        <input type="email" name="email" required style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 12px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Số điện thoại</label>
        <input type="text" name="phone" style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 12px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Địa chỉ</label>
        <input type="text" name="address" style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <div style="margin-bottom: 20px;">
        <label style="display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; color: #78350f;">Mật khẩu</label>
        <input type="password" name="password" required style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>
      <button type="submit" style="width: 100%; background: #d97706; color: white; border: none; padding: 11px; border-radius: 6px; font-weight: bold; cursor: pointer;">Đăng Ký</button>
    </form>
    
    <div style="text-align: center; margin-top: 15px; font-size: 13px; display: flex; justify-content: space-between;">
      <a href="login.php" style="color: #d97706; text-decoration: none; font-weight: bold;">Đã có tài khoản? Đăng nhập</a>
      <a href="index.php" style="color: #666; text-decoration: none;">← Về trang chủ</a>
    </div>
  </div>
</body>
</html>