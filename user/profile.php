<?php
include '../config.php';
include '../header.php';

if (!isset($_SESSION['user'])) {
    echo '<main class="container"><h2>Vui lòng <a href="../login.php">đăng nhập</a> để xem hồ sơ!</h2></main>';
    include '../footer.php';
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($full_name)) {
        $error = "Họ tên không được để trống!";
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $full_name, $phone, $address, $user_id);
        if ($stmt->execute()) {
            // Cập nhật lại session
            $_SESSION['user']['full_name'] = $full_name;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['address'] = $address;
            $success = "Cập nhật hồ sơ thành công!";
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại!";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();
?>

<main class="container" style="max-width: 600px;">
  <div style="background: white; padding: 30px; border-radius: 10px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
    <h2 style="margin-bottom: 20px; color: #78350f;"><i class="fa-solid fa-user-gear"></i> Hồ Sơ Cá Nhân</h2>

    <?php if (!empty($success)): ?>
      <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-weight: bold; border: 1px solid #34d399;">
        <?php echo $success; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-weight: bold; border: 1px solid #f87171;">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div style="margin-bottom: 15px;">
        <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Tên đăng nhập (Username)</label>
        <input type="text" value="<?php echo htmlspecialchars($current_user['username']); ?>" disabled style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px; background: #f3f4f6; color: #6b7280;">
      </div>

      <div style="margin-bottom: 15px;">
        <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Họ và tên</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($current_user['full_name']); ?>" required style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;">
      </div>

      <div style="margin-bottom: 15px;">
        <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Số điện thoại</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($current_user['phone'] ?? ''); ?>" placeholder="Nhập số điện thoại..." style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;">
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Địa chỉ mặc định</label>
        <textarea name="address" rows="3" placeholder="Số nhà, tên đường, quận huyện..." style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;"><?php echo htmlspecialchars($current_user['address'] ?? ''); ?></textarea>
      </div>

      <button type="submit" style="width: 100%; background: #d97706; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer;">
        Lưu thay đổi
      </button>
    </form>
  </div>
</main>

<?php include '../footer.php'; ?>