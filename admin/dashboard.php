<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config.php';
include 'header.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    echo '<main class="container" style="padding: 40px 0;"><h2>Bạn không có quyền truy cập trang quản trị!</h2></main>';
    include '../footer.php';
    exit;
}

function getScalar($conn, $sql, $key = 'count') {
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        return (int)($row[$key] ?? 0);
    }
    return 0;
}

$total_pets     = getScalar($conn, "SELECT COUNT(*) AS count FROM pets");
$total_products = getScalar($conn, "SELECT COUNT(*) AS count FROM products");
$total_orders   = getScalar($conn, "SELECT COUNT(*) AS count FROM orders");
$total_users    = getScalar($conn, "SELECT COUNT(*) AS count FROM users");
$total_revenue  = getScalar($conn, "SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders WHERE status != 'Đã hủy'", 'total');
?>

<main class="container">
  <h2><i class="fa-solid fa-chart-line"></i> Admin Dashboard - Quản Trị Hệ Thống</h2>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center;">
      <i class="fa-solid fa-wallet" style="font-size: 30px; color: #d97706; margin-bottom: 10px;"></i>
      <h3 style="font-size: 22px; color: #d97706;"><?php echo number_format($total_revenue, 0, ',', '.'); ?> đ</h3>
      <p style="color: #666; font-size: 14px;">Tổng Doanh Thu</p>
    </div>
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center;">
      <i class="fa-solid fa-dog" style="font-size: 30px; color: #d97706; margin-bottom: 10px;"></i>
      <h3 style="font-size: 24px; color: #333;"><?php echo $total_pets; ?></h3>
      <p style="color: #666; font-size: 14px;">Thú Cưng</p>
    </div>
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center;">
      <i class="fa-solid fa-box-open" style="font-size: 30px; color: #2563eb; margin-bottom: 10px;"></i>
      <h3 style="font-size: 24px; color: #333;"><?php echo $total_products; ?></h3>
      <p style="color: #666; font-size: 14px;">Sản Phẩm</p>
    </div>
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center;">
      <i class="fa-solid fa-receipt" style="font-size: 30px; color: #059669; margin-bottom: 10px;"></i>
      <h3 style="font-size: 24px; color: #333;"><?php echo $total_orders; ?></h3>
      <p style="color: #666; font-size: 14px;">Đơn Hàng</p>
    </div>
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center;">
      <i class="fa-solid fa-users" style="font-size: 30px; color: #7c3aed; margin-bottom: 10px;"></i>
      <h3 style="font-size: 24px; color: #333;"><?php echo $total_users; ?></h3>
      <p style="color: #666; font-size: 14px;">Khách Hàng</p>
    </div>
  </div>

  <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <h3 style="margin-bottom: 15px; color: #78350f;">Quản Lý Danh Mục</h3>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
      <a href="pets.php" style="background: #d97706; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
        <i class="fa-solid fa-paw"></i> Quản lý Thú Cưng (CRUD)
      </a>
      <a href="products.php" style="background: #2563eb; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
        <i class="fa-solid fa-box"></i> Quản lý Sản Phẩm
      </a>
      <a href="orders.php" style="background: #059669; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
        <i class="fa-solid fa-receipt"></i> Quản lý Đơn Hàng
      </a>
    </div>
  </div>
</main>

<?php include '../footer.php'; ?>