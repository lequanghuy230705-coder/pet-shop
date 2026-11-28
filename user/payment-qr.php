<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config.php';
include '../header.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo '<main class="container"><h2 style="text-align:center; padding: 40px; color: #78350f;">Không tìm thấy đơn hàng!</h2></main>';
    include '../footer.php';
    exit;
}
?>

<main class="container" style="padding: 40px 0; max-width: 600px;">
  <div style="background: white; padding: 30px; border-radius: 12px; border: 1.5px solid #fde68a; box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-align: center;">
    <h2 style="color: #78350f; margin-bottom: 10px;"><i class="fa-solid fa-qrcode"></i> Quét Mã QR Để Thanh Toán</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Vui lòng sử dụng ứng dụng Ngân hàng hoặc Ví điện tử để quét mã thanh toán cho đơn hàng <strong>#<?php echo $order_id; ?></strong></p>

    <div style="margin: 20px auto; padding: 15px; background: #fffbeb; display: inline-block; border-radius: 10px; border: 1px solid #f59e0b;">
      <img src="https://img.vietqr.io/image/VCB-123456789-compact2.png?amount=<?php echo $order['total_amount']; ?>&addInfo=PETSHOP%20<?php echo $order_id; ?>" alt="QR Code" style="width: 220px; height: 220px; object-fit: contain;">
    </div>

    <div style="background: #fdf6ed; padding: 15px; border-radius: 8px; text-align: left; margin: 20px 0; border: 1px solid #fde68a; font-size: 14px; color: #78350f;">
      <p style="margin-bottom: 5px;"><strong>Ngân hàng:</strong> Vietcombank (VCB)</p>
      <p style="margin-bottom: 5px;"><strong>Số tài khoản:</strong> 123456789</p>
      <p style="margin-bottom: 5px;"><strong>Chủ tài khoản:</strong> PET SHOP</p>
      <p style="margin-bottom: 5px;"><strong>Số tiền:</strong> <span style="color: #d97706; font-weight: bold; font-size: 16px;"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</span></p>
      <p style="margin: 0;"><strong>Nội dung chuyển khoản:</strong> <span style="background: #fef3c7; padding: 2px 6px; border-radius: 4px; font-weight: bold;">PETSHOP <?php echo $order_id; ?></span></p>
    </div>

    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 25px;">
      <a href="../index.php" style="background: #fef3c7; color: #92400e; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; border: 1px solid #f59e0b;">Về trang chủ</a>
      <a href="../index.php" style="background: #d97706; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">Đã chuyển khoản xong</a>
    </div>
  </div>
</main>

<?php include '../footer.php'; ?>