<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

function maskName($name) {
    $name = trim($name);
    if ($name === 'Khách vãng lai' || empty($name)) return 'Khách vãng lai';
    $parts = explode(' ', $name);
    $maskedParts = [];
    foreach ($parts as $part) {
        $len = mb_strlen($part, 'UTF-8');
        if ($len <= 2) {
            $maskedParts[] = mb_substr($part, 0, 1, 'UTF-8') . '*';
        } else {
            $maskedParts[] = mb_substr($part, 0, 1, 'UTF-8') . str_repeat('*', $len - 2) . mb_substr($part, -1, 1, 'UTF-8');
        }
    }
    return implode(' ', $maskedParts);
}

$is_logged_in = isset($_SESSION['user']);
$raw_name = $is_logged_in ? ($_SESSION['user']['fullname'] ?? $_SESSION['user']['username']) : '';
$display_name = maskName($raw_name);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if ($is_logged_in && !empty($raw_name)) {
        $rating = intval($_POST['rating']);
        $comment = trim($_POST['comment']);
        
        if (!empty($comment)) {
            $stmt_rev = $conn->prepare("INSERT INTO reviews (item_type, item_id, user_name, rating, comment) VALUES ('pet', ?, ?, ?, ?)");
            $stmt_rev->bind_param("isis", $id, $raw_name, $rating, $comment);
            $stmt_rev->execute();
            
            header("Location: pet-detail.php?id=" . $id);
            exit;
        }
    }
}

include 'header.php';

$stmt = $conn->prepare("SELECT pets.*, categories.category_name FROM pets 
LEFT JOIN categories ON pets.category_id = categories.category_id WHERE pets.pet_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo '<main class="container"><h2 style="text-align:center; padding: 40px; color: #78350f;">Không tìm thấy thú cưng!</h2><p style="text-align:center;"><a href="pets.php" style="color: #d97706; font-weight: bold;">Quay lại danh sách thú cưng</a></p></main>';
    include 'footer.php';
    exit;
}

$pet = $result->fetch_assoc();
$img_file = !empty($pet['image']) && file_exists("images/" . $pet['image']) ? "images/" . $pet['image'] : "images/default.jpg";

$category_id = $pet['category_id'];
$related_stmt = $conn->prepare("SELECT * FROM pets WHERE category_id = ? AND pet_id != ? ORDER BY RAND() LIMIT 4");
$related_stmt->bind_param("ii", $category_id, $id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();

$reviews_query = $conn->prepare("SELECT * FROM reviews WHERE item_type = 'pet' AND item_id = ? ORDER BY review_id DESC");
$reviews_query->bind_param("i", $id);
$reviews_query->execute();
$reviews_result = $reviews_query->get_result();

$avg_query = $conn->prepare("SELECT AVG(rating) as avg_star, COUNT(*) as total FROM reviews WHERE item_type = 'pet' AND item_id = ?");
$avg_query->bind_param("i", $id);
$avg_query->execute();
$avg_data = $avg_query->get_result()->fetch_assoc();
$avg_star = $avg_data['avg_star'] ? round($avg_data['avg_star'], 1) : 0;
$total_reviews = $avg_data['total'];
?>

<main class="container" style="padding-bottom: 40px;">
  <div style="background: white; padding: 30px; border-radius: 12px; border: 1.5px solid #fde68a; box-shadow: 0 4px 10px rgba(0,0,0,0.03); display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: start; margin-bottom: 40px;">
    
    <div style="width: 100%; height: 380px; background: #eee; border-radius: 8px; overflow: hidden; border: 1px solid #fde68a;">
      <img src="<?php echo $img_file; ?>" alt="<?php echo htmlspecialchars($pet['pet_name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

    <div>
      <span style="background: #fef3c7; color: #92400e; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; display: inline-block; margin-bottom: 10px; border: 1px solid #f59e0b;">
        🐾 <?php echo htmlspecialchars($pet['category_name'] ?? 'Thú cưng'); ?>
      </span>

      <h2 style="font-size: 26px; color: #78350f; margin-bottom: 10px; border: none; padding: 0;"><?php echo htmlspecialchars($pet['pet_name']); ?></h2>
      
      <div style="color: #f59e0b; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 5px;">
        <i class="fa-solid fa-star"></i>
        <span style="color: #333; font-weight: bold;"><?php echo $avg_star > 0 ? $avg_star : 'Chưa có'; ?></span>
        <span style="color: #666; font-size: 13px; margin-left: 5px;">(<?php echo $total_reviews; ?> đánh giá)</span>
      </div>

      <p style="font-size: 15px; color: #555; margin-bottom: 8px;"><strong>Giống:</strong> <?php echo htmlspecialchars($pet['breed']); ?></p>
      
      <?php if (!empty($pet['age'])): ?>
        <p style="font-size: 15px; color: #555; margin-bottom: 8px;"><strong>Tuổi:</strong> <?php echo htmlspecialchars($pet['age']); ?></p>
      <?php endif; ?>

      <?php if (!empty($pet['gender'])): ?>
        <p style="font-size: 15px; color: #555; margin-bottom: 12px;"><strong>Giới tính:</strong> <?php echo htmlspecialchars($pet['gender']); ?></p>
      <?php endif; ?>

      <div style="font-size: 24px; font-weight: bold; color: #d97706; margin: 15px 0;">
        <?php echo number_format($pet['price'], 0, ',', '.'); ?> đ
      </div>

      <p style="font-size: 14px; color: #555; line-height: 1.6; margin-bottom: 25px;">
        <?php echo nl2br(htmlspecialchars($pet['description'] ?? 'Thú cưng khỏe mạnh, đã được tiêm phòng đầy đủ và rất quấn chủ.')); ?>
      </p>

      <div style="display: flex; gap: 10px; align-items: center;">
        <button onclick="addToCart('pet_<?php echo $pet['pet_id']; ?>', '<?php echo addslashes($pet['pet_name']); ?>', <?php echo $pet['price']; ?>)" 
                style="background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; padding: 12px 25px; border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: background 0.2s;">
          <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ hàng
        </button>
        
        <a href="pets.php" style="color: #78350f; text-decoration: none; font-weight: 600; font-size: 14px; padding: 10px 15px; background: #fdf6ed; border-radius: 8px; border: 1px solid #fde68a;">
          &larr; Quay lại
        </a>
      </div>
    </div>
  </div>

  <div style="background: white; padding: 25px; border-radius: 12px; border: 1.5px solid #fde68a; margin-bottom: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
    <h3 style="color: #78350f; font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #fef3c7; padding-bottom: 10px;">
      <i class="fa-solid fa-comments"></i> Đánh Giá Sản Phẩm (<?php echo $reviews_result->num_rows; ?>)
    </h3>

    <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px;">
      <?php if ($reviews_result && $reviews_result->num_rows > 0): ?>
        <?php while ($rev = $reviews_result->fetch_assoc()): ?>
          <div style="padding: 12px 15px; background: #fffbeb; border-radius: 8px; border: 1px solid #fde68a;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
              <strong style="color: #78350f; font-size: 14px;"><?php echo htmlspecialchars(maskName($rev['user_name'])); ?></strong>
              <span style="color: #f59e0b; font-size: 12px;">
                <?php for($i = 0; $i < $rev['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
              </span>
            </div>
            <p style="font-size: 13px; color: #555; margin: 0; line-height: 1.5;"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
            <span style="font-size: 11px; color: #888; display: block; margin-top: 5px;"><?php echo $rev['created_at']; ?></span>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="color: #666; font-size: 14px; font-style: italic;">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên đánh giá nhé!</p>
      <?php endif; ?>
    </div>

    <?php if ($is_logged_in): ?>
      <h4 style="color: #78350f; font-size: 15px; margin-bottom: 10px;">Viết đánh giá của bạn</h4>
      <form method="POST" action="" style="display: flex; flex-direction: column; gap: 12px;">
        <div style="font-size: 13px; color: #4b5563; margin-bottom: 2px;">
          Đánh giá với tên tài khoản: <strong style="color: #d97706;"><?php echo htmlspecialchars($display_name); ?></strong>
        </div>

        <div>
          <label style="display: block; font-size: 13px; font-weight: bold; color: #78350f; margin-bottom: 5px;">Đánh giá sao</label>
          <select name="rating" style="width: 100%; max-width: 200px; padding: 8px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none; font-size: 13px; background: white;">
            <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
            <option value="4">⭐⭐⭐⭐ (4/5)</option>
            <option value="3">⭐⭐⭐ (3/5)</option>
            <option value="2">⭐⭐ (2/5)</option>
            <option value="1">⭐ (1/5)</option>
          </select>
        </div>

        <div>
          <label style="display: block; font-size: 13px; font-weight: bold; color: #78350f; margin-bottom: 5px;">Nội dung đánh giá</label>
          <textarea name="comment" rows="3" placeholder="Chia sẻ cảm nhận của bạn về bé thú cưng này..." style="width: 100%; padding: 10px; border: 1.5px solid #fde68a; border-radius: 6px; outline: none; font-size: 13px;" required></textarea>
        </div>

        <button type="submit" name="submit_review" style="align-self: flex-start; background: #d97706; color: white; border: none; padding: 9px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">Gửi đánh giá</button>
      </form>
    <?php else: ?>
      <div style="background: #fffbeb; border: 1px dashed #f59e0b; padding: 15px; border-radius: 8px; text-align: center; color: #78350f; font-size: 14px;">
        Vui lòng <a href="login.php" style="color: #d97706; font-weight: bold; text-decoration: underline;">đăng nhập</a> để viết đánh giá cho sản phẩm này!
      </div>
    <?php endif; ?>
  </div>

  <?php if ($related_result && $related_result->num_rows > 0): ?>
    <div>
      <h3 style="color: #78350f; font-size: 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-paw"></i> Thú Cưng Tương Tự
      </h3>
      <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
        <?php while($rel = $related_result->fetch_assoc()): 
            $rel_img = !empty($rel['image']) && file_exists("images/" . $rel['image']) ? "images/" . $rel['image'] : "images/default.jpg";
        ?>
          <div class="product-card" style="background: white; border-radius: 10px; border: 1.5px solid #fde68a; overflow: hidden; padding: 15px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
            <div class="card-img-wrapper" style="position: relative; margin-bottom: 10px;">
              <img src="<?php echo $rel_img; ?>" alt="<?php echo htmlspecialchars($rel['pet_name']); ?>" style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px;">
            </div>
            <div class="card-body">
              <h4 style="font-size: 16px; color: #78350f; margin-bottom: 5px;"><?php echo htmlspecialchars($rel['pet_name']); ?></h4>
              <p style="font-size: 13px; color: #666; margin-bottom: 5px;">Giống: <?php echo htmlspecialchars($rel['breed']); ?></p>
              <p style="color: #d97706; font-weight: bold; margin-bottom: 12px;"><?php echo number_format($rel['price'], 0, ',', '.'); ?> đ</p>
              <a href="pet-detail.php?id=<?php echo $rel['pet_id']; ?>" style="display: inline-block; background: #fef3c7; color: #92400e; padding: 6px 15px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #f59e0b;">
                Xem chi tiết
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include 'footer.php'; ?>