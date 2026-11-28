<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang Quản Trị - Pet Shop Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../styles.css">
</head>
<body style="background: #fffbeb; margin: 0; padding: 0;">

  <header style="display: flex; align-items: center; justify-content: space-between; padding: 12px 25px; background: linear-gradient(135deg, #78350f 0%, #b45309 100%); color: white; box-shadow: 0 4px 15px rgba(120, 53, 15, 0.2); margin: 12px 20px; border-radius: 14px; position: sticky; top: 12px; z-index: 1000; flex-wrap: wrap; gap: 15px;">
    
    <div class="logo">
      <a href="dashboard.php" style="color: #ffffff; font-size: 20px; font-weight: bold; text-decoration: none; display: flex; align-items: center; gap: 8px;">
         Pet Shop Admin
      </a>
    </div>

    <nav style="display: flex; align-items: center; gap: 16px; font-size: 14px; font-weight: 600;">
      <a href="dashboard.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
      <a href="categories.php" style="text-decoration: none; padding: 10px 15px; display: block;"><i class="fa-solid fa-list"></i> Quản Lý Danh Mục</a>
      <a href="pets.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;"><i class="fa-solid fa-dog"></i> Thú cưng</a>
      <a href="products.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;"><i class="fa-solid fa-box-open"></i> Phụ kiện</a>
      <a href="orders.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;"><i class="fa-solid fa-box-archive"></i> Đơn hàng</a>
      <a href="users.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;"><i class="fa-solid fa-users"></i> Khách hàng</a>
      
      <a href="../index.php" target="_blank" style="background: rgba(255,255,255,0.15); padding: 6px 12px; border-radius: 20px; color: #fef3c7; text-decoration: none; font-size: 13px;">
        <i class="fa-solid fa-globe"></i> Xem Website
      </a>
      
      <a href="../logout.php" style="color: #fef3c7; text-decoration: none; padding: 5px;" title="Đăng xuất">
        <i class="fa-solid fa-right-from-bracket" style="font-size: 16px;"></i>
      </a>
    </nav>
  </header>