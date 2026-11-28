</main>
  <footer>
    <div class="footer-content" style="display: flex; justify-content: space-between; max-width: 1140px; margin: 0 auto; padding: 20px;">
      <div>
        <h3 style="color: #fed7aa; margin-bottom: 10px;">🐾 PET SHOP</h3>
        <p style="color: #fde68a; font-size: 14px;">Hệ thống cửa hàng cung cấp thú cưng và phụ kiện hàng đầu.</p>
      </div>
      <div>
        <h4 style="color: #fed7aa; margin-bottom: 10px;">Liên Hệ</h4>
        <p style="font-size: 14px;"><i class="fa-solid fa-phone"></i> Hotline: 0901 234 567</p>
        <p style="font-size: 14px;"><i class="fa-solid fa-envelope"></i> Email: contact@petshop.com</p>
      </div>
    </div>
    <div style="text-align: center; border-top: 1px solid #78350f; padding-top: 15px; margin-top: 15px; font-size: 13px;">
      <p>&copy; 2026 Pet Shop</p>
    </div>
  </footer>

<script>
  function updateGlobalCartCount() {
    fetch('/pet-shop/get-cart-count.php')
      .then(response => response.json())
      .then(data => {
        let countEl = document.getElementById('cartCount');
        if (countEl) {
          countEl.innerText = data.total_count || 0;
        }
      })
      .catch(error => console.error('Lỗi cập nhật giỏ hàng:', error));
  }

  function addToCart(id, name, price) {
    fetch('/pet-shop/add-to-cart.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id: id, name: name, price: price, quantity: 1 })
    })
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        let countEl = document.getElementById('cartCount');
        if (countEl) countEl.innerText = data.total_count;
        alert(`Đã thêm "${name}" vào giỏ hàng thành công! 🐾`);
      } else {
        alert(data.message);
        if (data.message.includes('đăng nhập')) {
          window.location.href = '/pet-shop/login.php';
        }
      }
    })
    .catch(error => console.error('Lỗi:', error));
  }

  document.addEventListener('DOMContentLoaded', updateGlobalCartCount);
</script>
</body>
</html>