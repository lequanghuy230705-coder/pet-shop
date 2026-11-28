<?php
include '../config.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = trim($_POST['status']);

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    if ($stmt->execute()) {
        $message = "Đã cập nhật trạng thái đơn hàng #$order_id thành '$new_status'!";
    } else {
        $message = "Lỗi khi cập nhật trạng thái đơn hàng!";
    }
}

$sql = "SELECT orders.*, users.full_name, users.phone 
        FROM orders 
        LEFT JOIN users ON orders.user_id = users.user_id 
        ORDER BY orders.order_id DESC";
$orders = $conn->query($sql);
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="color: #78350f;"><i class="fa-solid fa-box-archive"></i> Quản Lý Đơn Hàng</h2>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #fef3c7; color: #92400e; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1.5px solid #fde68a;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div style="background: white; border-radius: 10px; border: 1.5px solid #fde68a; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
      <thead>
        <tr style="background: #fef3c7; color: #78350f; border-bottom: 2px solid #fde68a;">
          <th style="padding: 12px 15px;">Mã ĐH</th>
          <th style="padding: 12px 15px;">Khách Hàng</th>
          <th style="padding: 12px 15px;">Số Điện Thoại</th>
          <th style="padding: 12px 15px;">Ngày Đặt</th>
          <th style="padding: 12px 15px;">Tổng Tiền</th>
          <th style="padding: 12px 15px;">Trạng Thái</th>
          <th style="padding: 12px 15px; text-align: center;">Thao Tác / Cập Nhật</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($orders && $orders->num_rows > 0): ?>
          <?php while ($order = $orders->fetch_assoc()): 
              $status = trim($order['status']);
              $badge_bg = '#fef3c7'; $badge_color = '#92400e';
              if ($status === 'Đã hủy') { $badge_bg = '#fee2e2'; $badge_color = '#991b1b'; }
              elseif ($status === 'Đã giao' || $status === 'Hoàn thành') { $badge_bg = '#d1fae5'; $badge_color = '#065f46'; }
              elseif ($status === 'Đang xử lý') { $badge_bg = '#e0f2fe'; $badge_color = '#075985'; }
          ?>
            <tr style="border-bottom: 1px solid #fef3c7;">
              <td style="padding: 12px 15px; font-weight: bold; color: #b45309;">#<?php echo $order['order_id']; ?></td>
              <td style="padding: 12px 15px; font-weight: 600;"><?php echo htmlspecialchars($order['full_name'] ?? 'Khách vãng lai'); ?></td>
              <td style="padding: 12px 15px; color: #555;"><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></td>
              <td style="padding: 12px 15px; color: #666;"><?php echo $order['order_date']; ?></td>
              <td style="padding: 12px 15px; font-weight: bold; color: #d97706;"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</td>
              <td style="padding: 12px 15px;">
                <span style="background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                  <?php echo htmlspecialchars($order['status']); ?>
                </span>
              </td>
              <td style="padding: 12px 15px; text-align: center;">
                <div style="display: inline-flex; gap: 8px; align-items: center;">
                  <a href="order-detail.php?id=<?php echo $order['order_id']; ?>" style="background: #fef3c7; color: #92400e; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; border: 1px solid #f59e0b;" title="Xem chi tiết đơn hàng">
                    <i class="fa-solid fa-eye"></i> Chi tiết
                  </a>

                  <form method="POST" action="" style="display: inline-flex; gap: 4px; align-items: center; margin: 0;">
                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                    <select name="status" style="padding: 5px 6px; border-radius: 6px; border: 1px solid #fde68a; font-size: 12px; outline: none;">
                      <option value="Chờ xử lý" <?php if($status=='Chờ xử lý') echo 'selected'; ?>>Chờ xử lý</option>
                      <option value="Đang xử lý" <?php if($status=='Đang xử lý') echo 'selected'; ?>>Đang xử lý</option>
                      <option value="Đã giao" <?php if($status=='Đã giao') echo 'selected'; ?>>Đã giao</option>
                      <option value="Đã hủy" <?php if($status=='Đã hủy') echo 'selected'; ?>>Đã hủy</option>
                    </select>
                    <button type="submit" name="update_status" style="background: #d97706; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-weight: bold; font-size: 12px; cursor: pointer;">
                      Lưu
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="padding: 30px; text-align: center; color: #666;">Chưa có đơn hàng nào.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../footer.php'; ?>