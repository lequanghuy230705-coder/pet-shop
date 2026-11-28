<?php
include 'config.php';
include 'header.php';

$categories_result = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
?>

<main class="container" style="padding: 40px 0;">
  <h2 style="color: #78350f; margin-bottom: 25px; text-align: center;">
    <i class="fa-solid folder-open"></i> Danh Mục Sản Phẩm & Thú Cưng
  </h2>

  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
    <?php if ($categories_result && $categories_result->num_rows > 0): ?>
      <?php while ($cat = $categories_result->fetch_assoc()): 
          $is_pet = (strpos($cat['category_name'], 'Chó') !== false || strpos($cat['category_name'], 'Mèo') !== false);
          $target_page = $is_pet ? 'pets.php' : 'products.php';
      ?>
        <div style="background: white; border: 1.5px solid #fde68a; border-radius: 10px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
          <h3 style="color: #78350f; font-size: 16px; margin-bottom: 15px;"><?php echo htmlspecialchars($cat['category_name']); ?></h3>
          <a href="<?php echo $target_page; ?>?category_id=<?php echo $cat['category_id']; ?>" style="display: inline-block; background: #fef3c7; color: #92400e; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; border: 1.5px solid #f59e0b;">
            Xem sản phẩm
          </a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="grid-column: 1 / -1; text-align: center; color: #777;">Chưa có danh mục nào trong cơ sở dữ liệu.</p>
    <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>