<?php
// KHÔNG include header/footer ở đây – front controller của bạn đã lo.
// Form gọn, trung tính để khớp CSS sẵn có; bố cục giữ nguyên.
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Hiển thị lỗi flash (nếu có)
$err = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>
<section class="container" style="max-width:960px;margin:24px auto;">
  <h1 style="font-size:28px;margin:0 0 16px;">ĐĂNG NHẬP</h1>

  <?php if ($err): ?>
    <div style="background:#ffe8e8;border:1px solid #f5b5b5;color:#b10000;padding:10px 12px;border-radius:8px;margin-bottom:12px;">
      <?= htmlspecialchars($err) ?>
    </div>
  <?php endif; ?>

  <form action="?r=login" method="post" class="auth-form"
        style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;">
    <div style="margin-bottom:16px;">
      <label for="lg-username" style="display:block;margin-bottom:6px;font-weight:600;">
        Tên tài khoản hoặc địa chỉ email <span style="color:#d00">*</span>
      </label>
      <input id="lg-username" name="username" type="text" required
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"
             value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES) ?>">
    </div>

    <div style="margin-bottom:16px;">
      <label for="lg-password" style="display:block;margin-bottom:6px;font-weight:600;">
        Mật khẩu <span style="color:#d00">*</span>
      </label>
      <input id="lg-password" name="password" type="password" required
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="display:flex;align-items:center;gap:12px;margin:10px 0 18px;">
      <button type="submit"
              style="padding:12px 18px;border:none;border-radius:8px;background:#d9b7a1;color:#111;font-weight:700;cursor:pointer;">
        ĐĂNG NHẬP
      </button>

      <label style="display:flex;align-items:center;gap:8px;user-select:none;">
        <input type="checkbox" name="remember" value="1">
        Ghi nhớ mật khẩu
      </label>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="?r=forgot" style="text-decoration:none;">Quên mật khẩu?</a>
      <span>•</span>
      <span>Bạn chưa có tài khoản?</span>
      <a href="?r=register" style="text-decoration:none;">Đăng ký ngay</a>
    </div>
  </form>
</section>
