<?php
include '../config.php';
include '../header.php';

if (!isset($_SESSION['user'])) {
    echo '<main class="container"><h2>Vui lòng <a href="../login.php">đăng nhập</a> để xem chi tiết đơn hàng!</h2></main>';
    include '../footer.php';
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $check_stmt = $conn->prepare("SELECT status FROM orders WHERE order_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $order_id, $user_id);
    $check_stmt->execute();
    $res = $check_stmt->get_result();
    
    if ($res->num_rows > 0) {
        $ord_data = $res->fetch_assoc();
        $current_status = trim($ord_data['status']);
        
        if ($current_status === 'Chờ xử lý' || $current_status === 'Đang xử lý') {
            $update_stmt = $conn->prepare("UPDATE orders SET status = 'Đã hủy' WHERE order_id = ?");
            $update_stmt->bind_param("i", $order_id);
            
            if ($update_stmt->execute()) {
                $get_details = $conn->prepare("
                    SELECT od.*, 
                           COALESCE(p.pet_name, pr.product_name) as item_name 
                    FROM order_details od 
                    LEFT JOIN pets p ON od.pet_id = p.pet_id 
                    LEFT JOIN products pr ON od.product_id = pr.product_id 
                    WHERE od.order_id = ?
                ");
                $get_details->bind_param("i", $order_id);
                $get_details->execute();
                $details_res = $get_details->get_result();

                while ($det = $details_res->fetch_assoc()) {
                    // Xác định item_id dạng chuỗi giống như logic thêm vào giỏ hàng (ví dụ: pet_1 hoặc prod_2)
                    if (!empty($det['pet_id'])) {
                        $item_id = 'pet_' . $det['pet_id'];
                    } else {
                        $item_id = 'prod_' . $det['product_id'];
                    }

                    $item_name = $det['item_name'];
                    $price = $det['price'];
                    $quantity = $det['quantity'];

                    $check_cart = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND item_id = ?");
                    $check_cart->bind_param("is", $user_id, $item_id);
                    $check_cart->execute();
                    $cart_check_res = $check_cart->get_result();

                    if ($cart_check_res->num_rows > 0) {
                        $existing = $cart_check_res->fetch_assoc();
                        $new_qty = $existing['quantity'] + $quantity;
                        $update_cart = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND item_id = ?");
                        $update_cart->bind_param("iis", $new_qty, $user_id, $item_id);
                        $update_cart->execute();
                    } else {
                        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
                        $insert_cart->bind_param("issdi", $user_id, $item_id, $item_name, $price, $quantity);
                        $insert_cart->execute();
                    }
                }

                $success_msg = "Đã hủy đơn hàng và hoàn trả sản phẩm vào giỏ hàng thành công!";
            } else {
                $error_msg = "Không thể hủy đơn hàng, vui lòng thử lại.";
            }
        } else {
            $error_msg = "Đơn hàng đang ở trạng thái '$current_status', không thể hủy!";
        }
    } else {
        $error_msg = "Không tìm thấy đơn hàng hợp lệ.";
    }
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    echo '<main class="container"><h2>Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này!</h2><p><a href="orders.php">Quay lại danh sách đơn hàng</a></p></main>';
    include '../footer.php';
    exit;
}

$order = $order_result->fetch_assoc();

$details_query = "
    SELECT od.*, 
           COALESCE(p.pet_name, pr.product_name) as item_name,
           COALESCE(p.image, pr.image) as item_image
    FROM order_details od 
    LEFT JOIN pets p ON od.pet_id = p.pet_id 
    LEFT JOIN products pr ON od.product_id = pr.product_id 
    WHERE od.order_id = ?
";
$stmt_details = $conn->prepare($details_query);
$stmt_details->bind_param("i", $order_id);
$stmt_details->execute();
$details_result = $stmt_details->get_result();
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2><i class="fa-solid fa-file-invoice"></i> Chi Tiết Đơn Hàng (Mã đơn: <?php echo $order['order_id']; ?>)</h2>
    <a href="orders.php" style="color: #78350f; text-decoration: none; font-weight: bold; font-size: 14px;">
      &larr; Quay lại danh sách đơn hàng
    </a>
  </div>

  <?php if (!empty($success_msg)): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; border: 1px solid #34d399;">
      <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
      <div style="margin-top: 5px; font-weight: normal; font-size: 13px;">Bạn có thể kiểm tra lại tại <a href="cart.php" style="color: #065f46; text-decoration: underline; font-weight: bold;">Giỏ hàng của bạn</a>.</div>
    </div>
  <?php endif; ?>

  <?php if (!empty($error_msg)): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; border: 1px solid #f87171;">
      <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?>
    </div>
  <?php endif; ?>

  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px; align-items: start;">
    
    <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
      <h3 style="margin-bottom: 15px; color: #78350f; font-size: 16px; border-bottom: 1px solid #fef3c7; padding-bottom: 10px;">
        <i class="fa-solid fa-bag-shopping"></i> Sản phẩm đã đặt
      </h3>

      <div style="display: flex; flex-direction: column; gap: 15px;">
        <?php while ($item = $details_result->fetch_assoc()): 
            $img_path = !empty($item['item_image']) && file_exists("../images/" . $item['item_image']) ? "../images/" . $item['item_image'] : "../images/default.jpg";
        ?>
          <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px dashed #eee; padding-bottom: 12px; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 12px;">
              <img src="<?php echo $img_path; ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
              <div>
                <div style="font-weight: bold; font-size: 14px; color: #333;"><?php echo htmlspecialchars($item['item_name'] ?? 'Sản phẩm'); ?></div>
                <div style="color: #666; font-size: 12px; margin-top: 3px;">Số lượng: <?php echo $item['quantity']; ?></div>
              </div>
            </div>
            <div style="font-weight: bold; color: #d97706; font-size: 14px;">
              <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ
            </div>
          </div>
        <?php endwhile; ?>
      </div>

      <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #fde68a; padding-top: 15px;">
        <span style="font-size: 15px; font-weight: bold; color: #333;">Tổng tiền thanh toán:</span>
        <span style="font-size: 18px; font-weight: bold; color: #d97706;"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</span>
      </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
      <h3 style="margin-bottom: 15px; color: #78350f; font-size: 16px; border-bottom: 1px solid #fef3c7; padding-bottom: 10px;">
        <i class="fa-solid fa-circle-info"></i> Thông tin chung
      </h3>
      
      <div style="display: flex; flex-direction: column; gap: 12px; font-size: 14px; margin-bottom: 20px;">
        <div>
          <span style="color: #666; display: block; font-size: 12px;">Trạng thái đơn hàng:</span>
          <span style="display: inline-block; margin-top: 4px; background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
            <?php echo htmlspecialchars($order['status']); ?>
          </span>
        </div>

        <div>
          <span style="color: #666; display: block; font-size: 12px;">Ngày đặt hàng:</span>
          <strong style="color: #333;"><?php echo $order['order_date']; ?></strong>
        </div>

        <div>
          <span style="color: #666; display: block; font-size: 12px;">Người nhận:</span>
          <strong style="color: #333;"><?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></strong>
        </div>

        <div>
          <span style="color: #666; display: block; font-size: 12px;">Số điện thoại:</span>
          <strong style="color: #333;"><?php echo htmlspecialchars($_SESSION['user']['phone'] ?? 'Chưa cập nhật'); ?></strong>
        </div>

        <div>
          <span style="color: #666; display: block; font-size: 12px;">Địa chỉ giao hàng:</span>
          <strong style="color: #333;"><?php echo htmlspecialchars($_SESSION['user']['address'] ?? 'Tại cửa hàng'); ?></strong>
        </div>
      </div>

      <?php 
      $status_trimmed = trim($order['status']);
      if ($status_trimmed === 'Chờ xử lý' || $status_trimmed === 'Đang xử lý'): 
      ?>
        <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này? Các sản phẩm trong đơn sẽ được hoàn trả lại vào giỏ hàng của bạn.');">
          <button type="submit" name="cancel_order" style="width: 100%; background: #fee2e2; color: #991b1b; border: 1px solid #f87171; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;">
            <i class="fa-solid fa-ban"></i> Hủy đơn hàng & Hoàn giỏ
          </button>
        </form>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php include '../footer.php'; ?>