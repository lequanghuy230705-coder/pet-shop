<?php
include '../config.php';
include 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $category_id = intval($_POST['category_id']);
    $product_name = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = trim($_POST['description']);
    
    $image = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = __DIR__ . '/../images/'; 
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $img_name)) {
            $image = $img_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (category_id, product_name, price, quantity, description, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdiss", $category_id, $product_name, $price, $quantity, $description, $image);
    if ($stmt->execute()) {
        $message = "Thêm sản phẩm thành công!";
    } else {
        $message = "Lỗi khi thêm sản phẩm!";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    $category_id = intval($_POST['category_id']);
    $product_name = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $description = trim($_POST['description']);
    $current_image = $_POST['current_image'];

    $image = $current_image;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = __DIR__ . '/../images/'; 
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $img_name)) {
            $image = $img_name;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET category_id = ?, product_name = ?, price = ?, quantity = ?, description = ?, image = ? WHERE product_id = ?");
    $stmt->bind_param("isdissi", $category_id, $product_name, $price, $quantity, $description, $image, $product_id);
    if ($stmt->execute()) {
        $message = "Cập nhật thông tin sản phẩm thành công!";
    } else {
        $message = "Lỗi khi cập nhật sản phẩm!";
    }
}

// 3. Xử lý Xóa sản phẩm
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    header("Location: products.php");
    exit;
}

$edit_mode = false;
$edit_prod = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_prod = $stmt->get_result()->fetch_assoc();
}

$products = $conn->query("SELECT products.*, categories.category_name FROM products LEFT JOIN categories ON products.category_id = categories.category_id ORDER BY products.product_id DESC");
$categories = $conn->query("SELECT * FROM categories");
?>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #78350f;"><i class="fa-solid fa-box-open"></i> Quản Lý Sản Phẩm & Phụ Kiện</h2>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1px solid #a7f3d0;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div style="background: white; padding: 25px; border-radius: 10px; border: 1.5px solid #fde68a; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <h3 style="color: #78350f; font-size: 16px; margin-bottom: 15px;">
      <?php echo $edit_mode ? '✏️ Sửa Sản Phẩm #' . $edit_prod['product_id'] : '➕ Thêm Sản Phẩm Mới'; ?>
    </h3>
    
    <form method="POST" action="" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: flex-end;">
      
      <?php if ($edit_mode): ?>
        <input type="hidden" name="product_id" value="<?php echo $edit_prod['product_id']; ?>">
        <input type="hidden" name="current_image" value="<?php echo $edit_prod['image']; ?>">
      <?php endif; ?>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Danh mục</label>
        <select name="category_id" required style="width: 100%; padding: 9px; border: 1.5px solid #fde68a; border-radius: 6px; background: white;">
          <?php while ($cat = $categories->fetch_assoc()): ?>
            <option value="<?php echo $cat['category_id']; ?>" <?php if($edit_mode && $edit_prod['category_id'] == $cat['category_id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($cat['category_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tên sản phẩm</label>
        <input type="text" name="product_name" value="<?php echo $edit_mode ? htmlspecialchars($edit_prod['product_name']) : ''; ?>" required style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Giá (VNĐ)</label>
        <input type="number" name="price" value="<?php echo $edit_mode ? $edit_prod['price'] : ''; ?>" required style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Số lượng kho</label>
        <input type="number" name="quantity" value="<?php echo $edit_mode ? $edit_prod['quantity'] : '10'; ?>" required style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Hình ảnh</label>
        <input type="file" name="image" style="width: 100%; font-size: 13px;">
      </div>

      <div style="grid-column: 1 / -1;">
        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Mô tả sản phẩm</label>
        <textarea name="description" rows="2" style="width: 100%; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px;"><?php echo $edit_mode ? htmlspecialchars($edit_prod['description']) : ''; ?></textarea>
      </div>
      
      <div style="display: flex; gap: 10px;">
        <?php if ($edit_mode): ?>
          <button type="submit" name="update_product" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;">Lưu Thay Đổi</button>
          <a href="products.php" style="background: #f3f4f6; color: #374151; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-flex; align-items: center;">Hủy</a>
        <?php else: ?>
          <button type="submit" name="add_product" style="background: #d97706; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer;"><i class="fa-solid fa-plus"></i> Thêm Sản Phẩm</button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div style="background: white; border-radius: 10px; border: 1.5px solid #fde68a; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
      <thead>
        <tr style="background: #fef3c7; color: #78350f; border-bottom: 2px solid #fde68a;">
          <th style="padding: 12px 15px;">Ảnh</th>
          <th style="padding: 12px 15px;">Tên sản phẩm</th>
          <th style="padding: 12px 15px;">Danh mục</th>
          <th style="padding: 12px 15px;">Giá</th>
          <th style="padding: 12px 15px;">Kho</th>
          <th style="padding: 12px 15px; text-align: center;">Thao Tác</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($products && $products->num_rows > 0): ?>
          <?php while ($prod = $products->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #fef3c7;">
              <td style="padding: 10px 15px;"><img src="../images/<?php echo !empty($prod['image']) ? $prod['image'] : 'default.jpg'; ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #fde68a;"></td>
              <td style="padding: 10px 15px; font-weight: bold; color: #78350f;"><?php echo htmlspecialchars($prod['product_name']); ?></td>
              <td style="padding: 10px 15px;"><span style="background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 10px; font-size: 12px; font-weight: bold;"><?php echo htmlspecialchars($prod['category_name'] ?? 'Chưa phân loại'); ?></span></td>
              <td style="padding: 10px 15px; font-weight: bold; color: #d97706;"><?php echo number_format($prod['price'], 0, ',', '.'); ?> đ</td>
              <td style="padding: 10px 15px; font-weight: bold; color: #374151;"><?php echo $prod['quantity']; ?></td>
              <td style="padding: 10px 15px; text-align: center; display: flex; justify-content: center; gap: 8px; align-items: center; height: 70px;">
                <a href="products.php?edit=<?php echo $prod['product_id']; ?>" style="background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; border: 1px solid #f59e0b;"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                <a href="products.php?delete=<?php echo $prod['product_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold;"><i class="fa-solid fa-trash"></i> Xóa</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" style="padding: 30px; text-align: center; color: #666;">Chưa có sản phẩm nào.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../footer.php'; ?>