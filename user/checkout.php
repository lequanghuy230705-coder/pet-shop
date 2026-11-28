<?php
ob_start(); 
include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    include '../header.php';
    echo '<main class="container"><h2>Vui lòng <a href="../login.php">đăng nhập</a> để thanh toán!</h2></main>';
    include '../footer.php';
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$user = $_SESSION['user'];

$cart_result = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");
if (!$cart_result || $cart_result->num_rows == 0) {
    include '../header.php';
    echo '<main class="container"><h2>Giỏ hàng của bạn đang trống! <a href="../index.php">Quay về trang chủ</a></h2></main>';
    include '../footer.php';
    exit;
}

$total_money = 0;
$cart_items = [];
while ($item = $cart_result->fetch_assoc()) {
    $cart_items[] = $item;
    $total_money += $item['price'] * $item['quantity'];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : 'Tiền mặt';

    if (empty($full_name) || empty($phone) || empty($address)) {
        $error = "Vui lòng điền đầy đủ thông tin giao hàng!";
    } else {
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, order_date) VALUES (?, ?, 'Đang xử lý', NOW())");
        $stmt->bind_param("id", $user_id, $total_money);
        
        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;

            $payment_status = ($payment_method === 'Chuyển khoản') ? 'Chờ thanh toán' : 'Đã thanh toán';
            $stmt_pay = $conn->prepare("INSERT INTO payments (order_id, payment_method, payment_date, payment_status) VALUES (?, ?, NOW(), ?)");
            $stmt_pay->bind_param("iss", $order_id, $payment_method, $payment_status);
            $stmt_pay->execute();

            foreach ($cart_items as $ci) {
                $item_id_str = $ci['item_id']; // Ví dụ: 'pet_1' hoặc 'prod_2'
                $product_id = null;
                $pet_id = null;

                if (strpos($item_id_str, 'pet_') === 0) {
                    $pet_id = intval(str_replace('pet_', '', $item_id_str));
                } else {
                    $product_id = intval(str_replace('prod_', '', $item_id_str));
                }

                $price = $ci['price'];
                $quantity = $ci['quantity'];

                $stmt_detail = $conn->prepare("INSERT INTO order_details (order_id, product_id, pet_id, quantity, price) VALUES (?, ?, ?, ?, ?)");
                $stmt_detail->bind_param("iiiid", $order_id, $product_id, $pet_id, $quantity, $price);
                $stmt_detail->execute();
            }

            $conn->query("DELETE FROM cart WHERE user_id = $user_id");

            if ($payment_method === 'Chuyển khoản') {
                header("Location: payment-qr.php?order_id=" . $order_id);
                exit;
            } else {
                $success = "Đặt hàng thành công! Mã đơn hàng của bạn là: #" . $order_id;
            }
        } else {
            $error = "Lỗi đặt hàng, vui lòng thử lại!";
        }
    }
}

include '../header.php';
?>

<main class="container">
  <h2><i class="fa-solid fa-credit-card"></i> Xác Nhận Thanh Toán</h2>

  <?php if (!empty($error)): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; border: 1px solid #f87171;">
      <?php echo $error; ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($success)): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 25px; border-radius: 10px; text-align: center; margin-bottom: 30px; border: 1px solid #34d399;">
      <i class="fa-solid fa-circle-check" style="font-size: 40px; margin-bottom: 10px;"></i>
      <h3 style="font-size: 20px; margin-bottom: 10px;"><?php echo $success; ?></h3>
      <p style="margin-bottom: 20px;">Cảm ơn bạn đã ủng hộ Pet Shop. Chúng tôi sẽ liên hệ giao hàng sớm nhất!</p>
      <a href="../index.php" style="background: #d97706; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">Về trang chủ</a>
    </div>
  <?php else: ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start;">
      <!-- Form thông tin giao hàng & Phương thức thanh toán -->
      <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
        <h3 style="margin-bottom: 20px; color: #78350f;"><i class="fa-solid fa-truck-fast"></i> Thông Tin Người Nhận</h3>
        <form method="POST" action="">
          <div style="margin-bottom: 15px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Họ và tên</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['fullname'] ?? $user['full_name'] ?? ''); ?>" required style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;">
          </div>
          <div style="margin-bottom: 15px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Số điện thoại</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required placeholder="Nhập số điện thoại nhận hàng..." style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;">
          </div>
          <div style="margin-bottom: 20px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Địa chỉ giao hàng</label>
            <textarea name="address" rows="3" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
          </div>

          <div style="margin-bottom: 25px; background: #fffbeb; padding: 15px; border-radius: 8px; border: 1px solid #fde68a;">
            <label style="display: block; font-size: 14px; margin-bottom: 10px; font-weight: bold; color: #78350f;"><i class="fa-solid fa-wallet"></i> Phương thức thanh toán</label>
            <div style="display: flex; gap: 20px; align-items: center;">
              <label style="cursor: pointer; font-size: 14px; color: #333; display: flex; align-items: center; gap: 6px; font-weight: 500;">
                <input type="radio" name="payment_method" value="Tiền mặt" checked style="accent-color: #d97706;"> Tiền mặt (COD)
              </label>
              <label style="cursor: pointer; font-size: 14px; color: #333; display: flex; align-items: center; gap: 6px; font-weight: 500;">
                <input type="radio" name="payment_method" value="Chuyển khoản" style="accent-color: #d97706;"> Chuyển khoản ngân hàng
              </label>
            </div>
          </div>

          <button type="submit" name="place_order" class="btn-checkout" style="width: 100%; text-align: center; cursor: pointer; background: #d97706; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; font-size: 15px;">
            <i class="fa-solid fa-paper-plane"></i> Đặt hàng ngay
          </button>
        </form>
      </div>

      <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
        <h3 style="margin-bottom: 20px; color: #78350f;"><i class="fa-solid fa-receipt"></i> Đơn Hàng Của Bạn</h3>
        <div style="max-height: 250px; overflow-y: auto; margin-bottom: 15px;">
          <?php foreach ($cart_items as $item): ?>
            <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 12px; border-bottom: 1px dashed #eee; padding-bottom: 8px;">
              <div>
                <span style="font-weight: 600;"><?php echo htmlspecialchars($item['item_name']); ?></span>
                <div style="color: #666; font-size: 12px;">SL: <?php echo $item['quantity']; ?></div>
              </div>
              <div style="font-weight: bold; color: #d97706;">
                <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div style="border-top: 2px solid #fde68a; padding-top: 15px; display: flex; justify-content: space-between; font-size: 16px; font-weight: bold;">
          <span>Tổng thanh toán:</span>
          <span style="color: #d97706;"><?php echo number_format($total_money, 0, ',', '.'); ?> đ</span>
        </div>
      </div>
    </div>

  <?php endif; ?>
</main>

<?php include '../footer.php'; ?>