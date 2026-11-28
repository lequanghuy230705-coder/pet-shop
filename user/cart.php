<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config.php';

if (isset($_SESSION['user']) && isset($_GET['remove'])) {
    $user_id = $_SESSION['user']['user_id'];
    $remove_id = $_GET['remove'];
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND item_id = ?");
    $stmt->bind_param("is", $user_id, $remove_id);
    $stmt->execute();
    
    header("Location: cart.php");
    exit;
}

include '../header.php';

if (!isset($_SESSION['user'])) {
    echo '<main class="container"><h2>Vui lòng <a href="../login.php">đăng nhập</a> để xem giỏ hàng!</h2></main>';
    include '../footer.php';
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$cart_result = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");
?>

<main class="container">
  <h2><i class="fa-solid fa-cart-shopping"></i> Giỏ Hàng Của Bạn</h2>

  <?php if ($cart_result && $cart_result->num_rows > 0): ?>
    <div class="cart-container">
      <?php 
      $total_money = 0;
      while ($item = $cart_result->fetch_assoc()): 
          $subtotal = $item['price'] * $item['quantity'];
          $total_money += $subtotal;
      ?>
        <div class="cart-item">
          <div>
            <h4><?php echo htmlspecialchars($item['item_name']); ?></h4>
            <div class="cart-item-price">Đơn giá: <?php echo number_format($item['price'], 0, ',', '.'); ?> đ</div>
          </div>
          
          <div class="cart-item-right">
            <div>Số lượng: <strong><?php echo $item['quantity']; ?></strong></div>
            <div class="subtotal"><?php echo number_format($subtotal, 0, ',', '.'); ?> đ</div>
            <a href="cart.php?remove=<?php echo urlencode($item['item_id']); ?>" class="btn-remove" title="Xóa sản phẩm">
              <i class="fa-solid fa-trash"></i>
            </a>
          </div>
        </div>
      <?php endwhile; ?>

      <div class="cart-summary">
        <h3>Tổng cộng: <span style="color: #d97706;"><?php echo number_format($total_money, 0, ',', '.'); ?> đ</span></h3>
        
        <a href="checkout.php" class="btn-checkout" style="display: inline-block; text-align: center; text-decoration: none;">
          <i class="fa-solid fa-paper-plane"></i> Tiến hành thanh toán
        </a>
      </div>
    </div>
  <?php else: ?>
    <div class="cart-container empty-cart">
      <i class="fa-solid fa-cart-arrow-down" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
      <p style="font-size: 16px; margin-bottom: 20px;">Giỏ hàng của bạn đang trống!</p>
      <a href="../index.php" style="background: #d97706; color: white; padding: 10px 25px; border-radius: 6px; text-decoration: none; font-weight: bold;">
        Khám phá sản phẩm ngay
      </a>
    </div>
  <?php endif; ?>
</main>

<?php include '../footer.php'; ?>