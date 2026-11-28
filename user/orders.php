<?php
include '../config.php';
include '../header.php';

if (!isset($_SESSION['user'])) {
    echo '<main class="container"><h2>Vui lòng <a href="../login.php">đăng nhập</a> để xem lịch sử đơn hàng!</h2></main>';
    include '../footer.php';
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$message = '';

if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    
    $check_stmt = $conn->prepare("SELECT status FROM orders WHERE order_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $cancel_id, $user_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $order_data = $result->fetch_assoc();
        $current_status = trim($order_data['status']);
        
        if ($current_status !== 'Đã giao' && $current_status !== 'Hoàn thành' && $current_status !== 'Đã hủy') {
            $update_stmt = $conn->prepare("UPDATE orders SET status = 'Đã hủy' WHERE order_id = ?");
            $update_stmt->bind_param("i", $cancel_id);
            if ($update_stmt->execute()) {
                $message = "Đã hủy đơn hàng #$cancel_id thành công!";
            } else {
                $message = "Lỗi khi hủy đơn hàng!";
            }
        } else {
            $message = "Không thể hủy đơn hàng này vì đã được giao hoặc đã hủy trước đó.";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2><i class="fa-solid fa-box-archive"></i> Đơn Hàng Của Tôi</h2>
    <a href="../index.php" style="color: #78350f; text-decoration: none; font-weight: bold; font-size: 14px;">
      &larr; Tiếp tục mua sắm
    </a>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #fef3c7; color: #92400e; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1.5px solid #fde68a;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <?php if ($orders_result->num_rows > 0): ?>
    <div style="display: flex; flex-direction: column; gap: 15px;">
      <?php while ($order = $orders_result->fetch_assoc()): 
          $status = trim($order['status']);
          $badge_bg = '#fef3c7';
          $badge_color = '#92400e';
          
          if ($status === 'Đã hủy') {
              $badge_bg = '#fee2e2';
              $badge_color = '#991b1b';
          } elseif ($status === 'Đã giao' || $status === 'Hoàn thành') {
              $badge_bg = '#d1fae5';
              $badge_color = '#065f46';
          }
      ?>
        <div style="background: white; padding: 20px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 2px 8px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
          
          <div>
            <div style="font-size: 15px; font-weight: bold; color: #78350f; margin-bottom: 5px;">
              Mã đơn hàng: #<?php echo $order['order_id']; ?>
            </div>
            <div style="font-size: 13px; color: #666; display: flex; gap: 15px; flex-wrap: wrap;">
              <span><i class="fa-regular fa-calendar"></i> <?php echo $order['order_date']; ?></span>
              <span>Tổng tiền: <strong style="color: #d97706;"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</strong></span>
            </div>
          </div>

          <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <span style="background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
              <?php echo htmlspecialchars($order['status']); ?>
            </span>

            <a href="order-detail.php?id=<?php echo $order['order_id']; ?>" style="background: #fef3c7; color: #92400e; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #f59e0b; display: inline-flex; align-items: center; gap: 5px;">
              <i class="fa-solid fa-eye"></i> Xem chi tiết
            </a>

            <?php if ($status !== 'Đã giao' && $status !== 'Hoàn thành' && $status !== 'Đã hủy'): ?>
              <a href="orders.php?cancel_id=<?php echo $order['order_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?php echo $order['order_id']; ?> này không?');" style="background: #fee2e2; color: #991b1b; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #f87171; display: inline-flex; align-items: center; gap: 5px;">
                <i class="fa-solid fa-ban"></i> Hủy đơn
              </a>
            <?php endif; ?>

          </div>

        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div style="background: white; padding: 40px; text-align: center; border-radius: 10px; border: 1.5px solid #fde68a;">
      <p style="color: #666; font-size: 15px; margin-bottom: 15px;">Bạn chưa có đơn hàng nào.</p>
      <a href="../pets.php" style="background: #d97706; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
        Khám phá thú cưng ngay
      </a>
    </div>
  <?php endif; ?>
</main>

<?php include '../footer.php'; ?>