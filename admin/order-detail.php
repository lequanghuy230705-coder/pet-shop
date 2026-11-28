<?php
include '../config.php';
include 'header.php';

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT orders.*, users.full_name, users.email, users.phone FROM orders LEFT JOIN users ON orders.user_id = users.user_id WHERE orders.order_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
} else {
    die("Lỗi truy vấn đơn hàng: " . $conn->error);
}

if (!$order) {
    echo '<main class="container"><div style="padding: 40px; text-align: center; color: #991b1b; font-weight: bold;">Không tìm thấy đơn hàng!</div></main>';
    include '../footer.php';
    exit;
}

$items_query = $conn->prepare("SELECT * FROM order_details WHERE order_id = ?");

if (!$items_query) {
    echo '<main class="container"><div style="background: #fee2e2; color: #991b1b; padding: 20px; border-radius: 8px; margin: 20px 0;"><strong>Lỗi CSDL:</strong> Không tìm thấy bảng lưu chi tiết đơn hàng (có thể tên bảng là <code>order_details</code> thay vì <code>order_items</code>). Chi tiết lỗi từ MySQL: ' . $conn->error . '</div></main>';
    include '../footer.php';
    exit;
}

$items_query->bind_param("i", $order_id);
$items_query->execute();
$items = $items_query->get_result();
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #78350f;"><i class="fa-solid fa-file-invoice"></i> Chi Tiết Đơn Hàng #<?php echo $order['order_id']; ?></h2>
    <a href="orders.php" style="background: #f3f4f6; color: #374151; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold;">
      ← Quay lại danh sách đơn
    </a>
  </div>

  <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 30px;">
    <div style="background: white; padding: 20px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
      <h3 style="color: #78350f; font-size: 15px; margin-bottom: 15px; border-bottom: 1px solid #fef3c7; padding-bottom: 8px;">Thông Tin Khách Hàng</h3>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['full_name'] ?? 'Khách vãng lai'); ?></p>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></p>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
    </div>

    <div style="background: white; padding: 20px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
      <h3 style="color: #78350f; font-size: 15px; margin-bottom: 15px; border-bottom: 1px solid #fef3c7; padding-bottom: 8px;">Thông Tin Đơn Hàng</h3>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Ngày đặt:</strong> <?php echo $order['order_date']; ?></p>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Trạng thái:</strong> <span style="color: #d97706; font-weight: bold;"><?php echo htmlspecialchars($order['status']); ?></span></p>
      <p style="margin-bottom: 8px; font-size: 14px;"><strong>Tổng thanh toán:</strong> <span style="color: #d97706; font-weight: bold; font-size: 16px;"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</span></p>
    </div>
  </div>

  <div style="background: white; border-radius: 10px; border: 1.5px solid #fde68a; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <h3 style="color: #78350f; font-size: 15px; padding: 20px 20px 0 20px; margin-bottom: 15px;">Danh Sách Sản Phẩm Trong Đơn</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
      <thead>
        <tr style="background: #fef3c7; color: #78350f; border-bottom: 2px solid #fde68a;">
          <th style="padding: 12px 20px;">Tên sản phẩm / Thú cưng</th>
          <th style="padding: 12px 20px;">Đơn giá</th>
          <th style="padding: 12px 20px;">Số lượng</th>
          <th style="padding: 12px 20px;">Thành tiền</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($items && $items->num_rows > 0): ?>
          <?php while ($item = $items->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #fef3c7;">
              <td style="padding: 12px 20px; font-weight: 600; color: #78350f;"><?php echo htmlspecialchars($item['item_name'] ?? 'Sản phẩm #' . ($item['product_id'] ?? $item['pet_id'] ?? '')); ?></td>
              <td style="padding: 12px 20px;"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
              <td style="padding: 12px 20px; font-weight: bold;"><?php echo $item['quantity']; ?></td>
              <td style="padding: 12px 20px; font-weight: bold; color: #d97706;"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" style="padding: 30px; text-align: center; color: #666;">Không có chi tiết sản phẩm nào trong đơn hàng này.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../footer.php'; ?>