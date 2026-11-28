<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pet Shop - Thế giới thú cưng & phụ kiện</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/pet-shop/styles.css">
</head>
<body>

  <header style="display: flex; align-items: center; justify-content: space-between; padding: 12px 30px; background: linear-gradient(135deg, #b45309 0%, #d97706 100%); color: white; box-shadow: 0 4px 12px rgba(217, 119, 6, 0.15); border-bottom: 2px solid #f59e0b; position: sticky; top: 0; z-index: 1000; flex-wrap: wrap; gap: 15px;">
    
    <div class="logo">
      <a href="/pet-shop/index.php" style="color: #ffffff; font-size: 22px; font-weight: bold; text-decoration: none; display: flex; align-items: center; gap: 8px;">
        🐾 Pet Shop
      </a>
    </div>

    <div class="search-box" style="flex: 1; max-width: 350px; min-width: 200px;">
      <form action="/pet-shop/pets.php" method="GET" style="display: flex; width: 100%; align-items: center; background: #ffffff; border-radius: 20px; overflow: hidden; border: 1.5px solid #fef3c7; padding: 2px 10px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);">
        <input type="text" name="search" placeholder="Tìm kiếm thú cưng, phụ kiện..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" style="border: none; outline: none; width: 100%; padding: 6px; font-size: 13px; color: #1c1917; background: transparent;">
        <button type="submit" style="background: none; border: none; cursor: pointer; color: #d97706; padding: 5px;">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
      </form>
    </div>

    <nav style="display: flex; align-items: center; gap: 16px; font-size: 14px; font-weight: 600;">
      <a href="/pet-shop/index.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; opacity: 0.95;">
        <i class="fa-solid fa-house"></i> Trang chủ
      </a>
      
      <a href="/pet-shop/categories.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; opacity: 0.95;">
        <i class="fa-solid fa-list"></i> Danh mục
      </a>

      <a href="/pet-shop/pets.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; opacity: 0.95;">
        <i class="fa-solid fa-dog"></i> Thú cưng
      </a>

      <a href="/pet-shop/products.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; opacity: 0.95;">
        <i class="fa-solid fa-box-open"></i> Sản phẩm
      </a>

      <a href="/pet-shop/user/cart.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; position: relative; background: rgba(0,0,0,0.12); padding: 6px 14px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);">
        <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng 
        <span id="cartCount" style="background: #ef4444; color: white; padding: 1px 6px; border-radius: 10px; font-size: 11px; font-weight: bold; margin-left: 2px;">0</span>
      </a>

      <?php if (isset($_SESSION['user'])): ?>
        <a href="/pet-shop/user/orders.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px; opacity: 0.95;">
          <i class="fa-solid fa-box-archive"></i> Đơn hàng
        </a>

        <a href="/pet-shop/user/profile.php" title="Chỉnh sửa hồ sơ" style="background: #78350f; color: #fef3c7; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-weight: bold; border: 1px solid #b45309;">
          <i class="fa-solid fa-user"></i> <span><?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? 'Tài khoản'); ?></span>
        </a>

        <a href="/pet-shop/logout.php" style="color: #fef3c7; text-decoration: none; padding: 5px; opacity: 0.85;" title="Đăng xuất">
          <i class="fa-solid fa-right-from-bracket" style="font-size: 16px;"></i>
        </a>
      <?php else: ?>
        <a href="/pet-shop/login.php" style="color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 5px;">
          <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
        </a>
        <a href="/pet-shop/register.php" style="background: #78350f; color: #fef3c7; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px; border: 1px solid #b45309;">
          <i class="fa-solid fa-user-plus"></i> Đăng ký
        </a>
      <?php endif; ?>
    </nav>
  </header>

