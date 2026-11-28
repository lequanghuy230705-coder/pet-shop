<?php
include '../config.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); 
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $message = "Tên đăng nhập này đã tồn tại!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $password, $full_name, $email, $phone, $role);
        if ($stmt->execute()) {
            $message = "Thêm tài khoản thành công!";
        } else {
            $message = "Lỗi khi thêm tài khoản!";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $user_id = intval($_POST['user_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);
    $new_password = trim($_POST['password']);

    if (!empty($new_password)) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, password = ? WHERE user_id = ?");
        $stmt->bind_param("sssssi", $full_name, $email, $phone, $role, $new_password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, role = ? WHERE user_id = ?");
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $role, $user_id);
    }

    if ($stmt->execute()) {
        $message = "Cập nhật tài khoản thành công!";
    } else {
        $message = "Lỗi khi cập nhật tài khoản!";
    }
}

if (isset($_GET['delete'])) {
    $user_id_to_delete = intval($_GET['delete']);
    if ($user_id_to_delete == $_SESSION['user']['user_id']) {
        $message = "Bạn không thể xóa tài khoản quản trị của chính mình đang đăng nhập!";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id_to_delete);
        if ($stmt->execute()) {
            $message = "Đã xóa tài khoản thành công!";
        } else {
            $message = "Lỗi khi xóa tài khoản!";
        }
    }
}

$edit_mode = false;
$edit_user = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_user = $stmt->get_result()->fetch_assoc();
}

$users_result = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #78350f;"><i class="fa-solid fa-users"></i> Quản Lý Khách Hàng & Phân Quyền</h2>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #fef3c7; color: #92400e; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1.5px solid #fde68a;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <h3 style="color: #78350f; font-size: 16px; margin-bottom: 15px;">
      <?php echo $edit_mode ? '✏️ Sửa Thông Tin Tài Khoản #' . $edit_user['user_id'] : '➕ Thêm Tài Khoản Mới'; ?>
    </h3>
    
    <form method="POST" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: flex-end;">
      
      <?php if ($edit_mode): ?>
        <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
      <?php endif; ?>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tên đăng nhập</label>
        <input type="text" name="username" value="<?php echo $edit_mode ? htmlspecialchars($edit_user['username']) : ''; ?>" <?php echo $edit_mode ? 'readonly style="background: #f3f4f6;"' : 'required'; ?> style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">
          Mật khẩu <?php echo $edit_mode ? '<span style="font-weight:normal; color:#666;">(Bỏ trống nếu không đổi)</span>' : ''; ?>
        </label>
        <input type="password" name="password" <?php echo $edit_mode ? '' : 'required'; ?> style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Họ và tên</label>
        <input type="text" name="full_name" value="<?php echo $edit_mode ? htmlspecialchars($edit_user['full_name']) : ''; ?>" style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Email</label>
        <input type="email" name="email" value="<?php echo $edit_mode ? htmlspecialchars($edit_user['email']) : ''; ?>" style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Số điện thoại</label>
        <input type="text" name="phone" value="<?php echo $edit_mode ? htmlspecialchars($edit_user['phone']) : ''; ?>" style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Phân quyền (Role)</label>
        <select name="role" style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none; background: white;">
          <option value="user" <?php if($edit_mode && $edit_user['role']=='user') echo 'selected'; ?>>Khách hàng (User)</option>
          <option value="admin" <?php if($edit_mode && $edit_user['role']=='admin') echo 'selected'; ?>>Quản trị viên (Admin)</option>
        </select>
      </div>

      <div style="display: flex; gap: 10px; grid-column: 1 / -1;">
        <?php if ($edit_mode): ?>
          <button type="submit" name="update_user" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Lưu Thay Đổi
          </button>
          <a href="users.php" style="background: #f3f4f6; color: #374151; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-flex; align-items: center;">
            Hủy
          </a>
        <?php else: ?>
          <button type="submit" name="add_user" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            <i class="fa-solid fa-plus"></i> Thêm Tài Khoản
          </button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div style="background: white; border-radius: 10px; border: 1.5px solid #fde68a; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
      <thead>
        <tr style="background: #fef3c7; color: #78350f; border-bottom: 2px solid #fde68a;">
          <th style="padding: 12px 15px;">ID</th>
          <th style="padding: 12px 15px;">Tên tài khoản</th>
          <th style="padding: 12px 15px;">Họ và tên</th>
          <th style="padding: 12px 15px;">Email</th>
          <th style="padding: 12px 15px;">Số điện thoại</th>
          <th style="padding: 12px 15px;">Vai trò</th>
          <th style="padding: 12px 15px; text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($users_result && $users_result->num_rows > 0): ?>
          <?php while ($row = $users_result->fetch_assoc()): 
              $is_admin = (isset($row['role']) && $row['role'] === 'admin');
          ?>
            <tr style="border-bottom: 1px solid #fef3c7;">
              <td style="padding: 12px 15px; font-weight: bold; color: #b45309;">#<?php echo $row['user_id']; ?></td>
              <td style="padding: 12px 15px; font-weight: 600; color: #78350f;"><?php echo htmlspecialchars($row['username']); ?></td>
              <td style="padding: 12px 15px;"><?php echo htmlspecialchars($row['full_name'] ?? 'Chưa cập nhật'); ?></td>
              <td style="padding: 12px 15px; color: #555;"><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
              <td style="padding: 12px 15px; color: #555;"><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
              <td style="padding: 12px 15px;">
                <span style="background: <?php echo $is_admin ? '#d1fae5' : '#fef3c7'; ?>; color: <?php echo $is_admin ? '#065f46' : '#92400e'; ?>; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                  <?php echo $is_admin ? 'Quản trị (Admin)' : 'Khách hàng'; ?>
                </span>
              </td>
              <td style="padding: 12px 15px; text-align: center; display: flex; justify-content: center; gap: 8px; align-items: center; height: 70px;">
                <a href="users.php?edit=<?php echo $row['user_id']; ?>" style="background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; border: 1px solid #f59e0b;">
                  <i class="fa-solid fa-pen-to-square"></i> Sửa
                </a>
                <?php if ($row['user_id'] != $_SESSION['user']['user_id']): ?>
                  <a href="users.php?delete=<?php echo $row['user_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này không?');" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold;">
                    <i class="fa-solid fa-trash"></i> Xóa
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" style="padding: 30px; text-align: center; color: #666;">Chưa có tài khoản người dùng nào.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../footer.php'; ?>