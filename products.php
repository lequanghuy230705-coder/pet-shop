<?php
include 'config.php';
include 'header.php';

$check_table = $conn->query("SHOW TABLES LIKE 'products'");
if ($check_table->num_rows == 0) {
    echo '<main class="container"><h2>Bảng sản phẩm chưa được tạo trong cơ sở dữ liệu!</h2></main>';
    include 'footer.php';
    exit;
}

$current_cat = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$cat_ids = [];
$cat_check = $conn->query("SELECT category_id FROM categories 
WHERE category_name LIKE '%Thức ăn%' OR category_name 
LIKE '%Phụ kiện%' OR category_name LIKE '%Đồ chơi%'");
while ($c = $cat_check->fetch_assoc()) {
    $cat_ids[] = $c['category_id'];
}
if (empty($cat_ids)) {
    $cat_check_all = $conn->query("SELECT category_id FROM categories WHERE category_name NOT LIKE '%Chó%' AND category_name NOT LIKE '%Mèo%'");
    while ($c = $cat_check_all->fetch_assoc()) {
        $cat_ids[] = $c['category_id'];
    }
}
$in_clause = !empty($cat_ids) ? implode(',', $cat_ids) : '0';

$sql = "SELECT * FROM products WHERE category_id IN ($in_clause)";
$params = [];
$types = "";

if ($current_cat > 0) {
    $sql = "SELECT * FROM products WHERE category_id = ?";
    $params[] = $current_cat;
    $types .= "i";
}
if (!empty($search)) {
    $sql .= " AND (product_name LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}
$sql .= " ORDER BY product_id DESC";
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products_result = $stmt->get_result();
} else {
    $products_result = $conn->query($sql);
}
$categories_result = $conn->query("SELECT * FROM categories WHERE category_id IN ($in_clause)");
?>

<style>
  .btn-action {
    transition: all 0.25s ease-in-out;
    cursor: pointer;
  }

  .btn-detail:hover {
    border-color: #3b82f6 !important;
    color: #1d4ed8 !important;
    background: #eff6ff !important;
  }

  .btn-add:hover {
    border-color: #ef4444 !important;
    color: #991b1b !important;
    background: #fee2e2 !important;
  }
</style>

<main class="container">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
    <h2 style="color: #78350f; margin: 0;">
      <i class="fa-solid fa-box-open"></i> Danh Sách Phụ Kiện & Đồ Chơi <?php echo !empty($search) ? 'cho từ khóa: "' . htmlspecialchars($search) . '"' : ''; ?>
    </h2>

    <form method="GET" action="products.php" style="display: flex; gap: 5px;">
      <?php if ($current_cat > 0): ?>
        <input type="hidden" name="category_id" value="<?php echo $current_cat; ?>">
      <?php endif; ?>
      <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Tìm kiếm sản phẩm..." style="padding: 6px 12px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none; font-size: 13px;">
      <button type="submit" style="background: #d97706; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">Tìm</button>
    </form>
  </div>

  <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 25px; align-items: center; justify-content: center;">
    <a href="products.php<?php echo !empty($search) ? '?search=' . urlencode($search) : ''; ?>" style="
      text-decoration: none; 
      padding: 8px 18px; 
      border-radius: 20px; 
      font-size: 13px; 
      font-weight: bold; 
      transition: all 0.2s;
      background: <?php echo ($current_cat == 0) ? '#d97706' : '#ffffff'; ?>;
      color: <?php echo ($current_cat == 0) ? '#ffffff' : '#78350f'; ?>;
      border: 1.5px solid #f59e0b;
      box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    ">
       Tất cả sản phẩm
    </a>

    <?php if ($categories_result && $categories_result->num_rows > 0): ?>
      <?php while ($cat = $categories_result->fetch_assoc()): 
          $is_active = ($current_cat == $cat['category_id']);
          $cat_link = "products.php?category_id=" . $cat['category_id'] . (!empty($search) ? '&search=' . urlencode($search) : '');
      ?>
        <a href="<?php echo $cat_link; ?>" style="
          text-decoration: none; 
          padding: 8px 18px; 
          border-radius: 20px; 
          font-size: 13px; 
          font-weight: bold; 
          transition: all 0.2s;
          background: <?php echo $is_active ? '#d97706' : '#ffffff'; ?>;
          color: <?php echo $is_active ? '#ffffff' : '#78350f'; ?>;
          border: 1.5px solid #f59e0b;
          box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        ">
          <?php echo htmlspecialchars($cat['category_name']); ?>
        </a>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
  
  <div class="product-grid">
    <?php if ($products_result && $products_result->num_rows > 0): ?>
      <?php while($prod = $products_result->fetch_assoc()): 
        $img_file = !empty($prod['image']) && file_exists("images/" . $prod['image']) ? "images/" . $prod['image'] : "images/default.jpg";
      ?>
        <div class="product-card">
          <div class="card-img-wrapper">
            <span class="badge badge-prod">Phụ Kiện</span>
            <img src="<?php echo $img_file; ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
          </div>
          <div class="card-body">
            <div>
              <h3><?php echo htmlspecialchars($prod['product_name']); ?></h3>
              <p class="desc" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; font-size: 13px; color: #666; margin-bottom: 8px;"><?php echo htmlspecialchars($prod['description'] ?? ''); ?></p>
              <p class="price"><?php echo number_format($prod['price'], 0, ',', '.'); ?> đ</p>
            </div>
            
            <div style="display: flex; gap: 8px; margin-top: 12px;">
              <a href="product-detail.php?id=<?php echo $prod['product_id']; ?>" 
                 class="btn-action btn-detail"
                 style="flex: 1; background: #fdf6ed; color: #78350f; text-align: center; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; text-decoration: none; border: 1px solid #fde68a;">
                Xem chi tiết
              </a>

              <button onclick="addToCart('prod_<?php echo $prod['product_id']; ?>', '<?php echo addslashes($prod['product_name']); ?>', <?php echo $prod['price']; ?>)" 
                      class="btn-action btn-add"
                      style="flex: 1; background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;">
                <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ
              </button>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="grid-column: 1 / -1; text-align: center; color: #777; padding: 40px;">Không tìm thấy sản phẩm nào phù hợp.</p>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>