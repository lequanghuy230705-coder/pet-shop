<?php
include 'config.php';
include 'header.php';

$current_cat = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$search_keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$where_pet = "1=1";
$where_prod = "1=1";

if ($current_cat > 0) {
    $where_pet .= " AND category_id = $current_cat";
    $where_prod .= " AND category_id = $current_cat";
}

if (!empty($search_keyword)) {
    $safe_kw = $conn->real_escape_string($search_keyword);
    $where_pet .= " AND (pet_name LIKE '%$safe_kw%' OR breed LIKE '%$safe_kw%')";
    $where_prod .= " AND (product_name LIKE '%$safe_kw%')";
}

$categories_result = $conn->query("SELECT * FROM categories");

$pets_result = $conn->query("SELECT * FROM pets WHERE $where_pet ORDER BY pet_id DESC LIMIT 8");

$products_result = $conn->query("SHOW TABLES LIKE 'products'");
$has_products = ($products_result->num_rows > 0);
$products_list = $has_products ? $conn->query("SELECT * FROM products WHERE $where_prod ORDER BY product_id DESC LIMIT 8") : null;
?>

<main class="container">

  <div class="hero-banner" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%); color: white; padding: 40px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(217, 119, 6, 0.15);">
    <div class="hero-text">
      <h1 style="font-size: 32px; margin-bottom: 10px; color: #fff; border: none; padding: 0;">Chào mừng đến với Pet Shop 🐾</h1>
      <p style="font-size: 16px; margin-bottom: 20px; opacity: 0.95;">Nơi cung cấp thú cưng đáng yêu và phụ kiện chất lượng cao cho người bạn bốn chân của bạn.</p>
      <a href="pets.php" class="btn-hero" style="background: white; color: #92400e; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">Xem ngay thú cưng</a>
    </div>
  </div>

  <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 30px; align-items: center; justify-content: center;">
    <a href="index.php" style="
      text-decoration: none; 
      padding: 8px 18px; 
      border-radius: 20px; 
      font-size: 13px; 
      font-weight: bold; 
      transition: all 0.2s;
      background: <?php echo ($current_cat == 0 && empty($search_keyword)) ? '#d97706' : '#ffffff'; ?>;
      color: <?php echo ($current_cat == 0 && empty($search_keyword)) ? '#ffffff' : '#78350f'; ?>;
      border: 1.5px solid #f59e0b;
      box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    ">
      🐾 Tất cả
    </a>

    <?php if ($categories_result && $categories_result->num_rows > 0): ?>
      <?php while ($cat = $categories_result->fetch_assoc()): 
          $is_active = ($current_cat == $cat['category_id']);
      ?>
        <a href="index.php?category_id=<?php echo $cat['category_id']; ?>" style="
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

  <section style="margin-bottom: 40px;">
    <h2 style="font-size: 22px; color: #78350f; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
      <i class="fa-solid fa-dog"></i> Thú Cưng Nổi Bật
    </h2>
    <div class="product-grid">
      <?php if ($pets_result && $pets_result->num_rows > 0): ?>
        <?php while($pet = $pets_result->fetch_assoc()): ?>
          <div class="product-card">
            <div class="card-img-wrapper">
              <span class="badge badge-pet">Thú Cưng</span>
              <img src="images/<?php echo !empty($pet['image']) ? $pet['image'] : 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($pet['pet_name']); ?>">
            </div>
            <div class="card-body">
              <div>
                <h3><?php echo htmlspecialchars($pet['pet_name']); ?></h3>
                <p class="breed">Giống: <?php echo htmlspecialchars($pet['breed']); ?></p>
                <p class="price"><?php echo number_format($pet['price'], 0, ',', '.'); ?> đ</p>
              </div>
              
              <div style="display: flex; gap: 8px; margin-top: 12px;">
                <a href="pet-detail.php?id=<?php echo $pet['pet_id']; ?>" style="flex: 1; background: #fdf6ed; color: #78350f; text-align: center; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; text-decoration: none; border: 1px solid #fde68a;">
                  Chi tiết
                </a>
                <button onclick="addToCart('pet_<?php echo $pet['pet_id']; ?>', '<?php echo addslashes($pet['pet_name']); ?>', <?php echo $pet['price']; ?>)" 
                        style="flex: 1; background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;">
                  <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-cart-shopping"></i> Thêm
                </button>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; color: #777; padding: 20px;">Không tìm thấy thú cưng nào phù hợp với danh mục này.</p>
      <?php endif; ?>
    </div>
  </section>

  <?php if ($has_products): ?>
  <section style="margin-bottom: 40px;">
    <h2 style="font-size: 22px; color: #78350f; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
      <i class="fa-solid fa-box-open"></i> Phụ Kiện & Đồ Chơi
    </h2>
    <div class="product-grid">
      <?php if ($products_list && $products_list->num_rows > 0): ?>
        <?php while($prod = $products_list->fetch_assoc()): ?>
          <div class="product-card">
            <div class="card-img-wrapper">
              <span class="badge badge-prod">Phụ Kiện</span>
              <img src="images/<?php echo !empty($prod['image']) ? $prod['image'] : 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
            </div>
            <div class="card-body">
              <div>
                <h3><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                <p class="desc" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; font-size: 13px; color: #666; margin-bottom: 8px;"><?php echo htmlspecialchars($prod['description'] ?? ''); ?></p>
                <p class="price"><?php echo number_format($prod['price'], 0, ',', '.'); ?> đ</p>
              </div>
              
              <div style="display: flex; gap: 8px; margin-top: 12px;">
                <a href="product-detail.php?id=<?php echo $prod['product_id']; ?>" style="flex: 1; background: #fdf6ed; color: #78350f; text-align: center; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; text-decoration: none; border: 1px solid #fde68a;">
                  Chi tiết
                </a>
                <button onclick="addToCart('prod_<?php echo $prod['product_id']; ?>', '<?php echo addslashes($prod['product_name']); ?>', <?php echo $prod['price']; ?>)" 
                        style="flex: 1; background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; padding: 8px 4px; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;">
                  <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-cart-shopping"></i> Thêm
                </button>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; color: #777; padding: 20px;">Không tìm thấy sản phẩm nào phù hợp với danh mục này.</p>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

</main>

<?php include 'footer.php'; ?>