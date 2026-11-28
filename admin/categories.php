<?php
include '../config.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO categories (category_name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $category_name, $description);
    if ($stmt->execute()) {
        $message = "Thêm danh mục thành công!";
    } else {
        $message = "Lỗi khi thêm danh mục!";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {
    $category_id = intval($_POST['category_id']);
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?");
    $stmt->bind_param("ssi", $category_name, $description, $category_id);
    if ($stmt->execute()) {
        $message = "Cập nhật danh mục thành công!";
    } else {
        $message = "Lỗi khi cập nhật danh mục!";
    }
}

if (isset($_GET['delete'])) {
    $category_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    if ($stmt->execute()) {
        $message = "Đã xóa danh mục thành công!";
    } else {
        $message = "Lỗi khi xóa danh mục!";
    }
}

$edit_mode = false;
$edit_cat = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_cat = $stmt->get_result()->fetch_assoc();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY category_id DESC");
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #78350f;"><i class="fa-solid fa-list"></i> Quản Lý Danh Mục</h2>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #fef3c7; color: #92400e; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1.5px solid #fde68a;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <h3 style="color: #78350f; font-size: 16px; margin-bottom: 15px;">
      <?php echo $edit_mode ? '✏️ Sửa Danh Mục #' . $edit_cat['category_id'] : '➕ Thêm Danh Mục Mới'; ?>
    </h3>
    
    <form method="POST" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: flex-end;">
      
      <?php if ($edit_mode): ?>
        <input type="hidden" name="category_id" value="<?php echo $edit_cat['category_id']; ?>">
      <?php endif; ?>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tên danh mục</label>
        <input type="text" name="category_name" value="<?php echo $edit_mode ? htmlspecialchars($edit_cat['category_name']) : ''; ?>" required style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;">
      </div>

      <div style="grid-column: 1 / -1;">
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Mô tả</label>
        <textarea name="description" rows="2" style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none;"><?php echo $edit_mode ? htmlspecialchars($edit_cat['description']) : ''; ?></textarea>
      </div>

      <div style="display: flex; gap: 10px;">
        <?php if ($edit_mode): ?>
          <button type="submit" name="update_category" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Lưu Thay Đổi
          </button>
          <a href="categories.php" style="background: #f3f4f6; color: #374151; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-flex; align-items: center;">
            Hủy
          </a>
        <?php else: ?>
          <button type="submit" name="add_category" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">
            <i class="fa-solid fa-plus"></i> Thêm Danh Mục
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
          <th style="padding: 12px 15px;">Tên danh mục</th>
          <th style="padding: 12px 15px;">Mô tả</th>
          <th style="padding: 12px 15px; text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($categories && $categories->num_rows > 0): ?>
          <?php while ($cat = $categories->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #fef3c7;">
              <td style="padding: 12px 15px; font-weight: bold; color: #b45309;">#<?php echo $cat['category_id']; ?></td>
              <td style="padding: 12px 15px; font-weight: 600; color: #78350f;"><?php echo htmlspecialchars($cat['category_name']); ?></td>
              <td style="padding: 12px 15px; color: #666;"><?php echo htmlspecialchars($cat['description']); ?></td>
              <td style="padding: 12px 15px; text-align: center; display: flex; justify-content: center; gap: 8px; align-items: center; height: 60px;">
                <a href="categories.php?edit=<?php echo $cat['category_id']; ?>" style="background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; border: 1px solid #f59e0b;">
                  <i class="fa-solid fa-pen-to-square"></i> Sửa
                </a>
                <a href="categories.php?delete=<?php echo $cat['category_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold;">
                  <i class="fa-solid fa-trash"></i> Xóa
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" style="padding: 30px; text-align: center; color: #666;">Chưa có danh mục nào.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../footer.php'; ?>