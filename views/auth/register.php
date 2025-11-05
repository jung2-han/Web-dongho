<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$err = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>
<section class="container" style="max-width:960px;margin:24px auto;">
  <h1 style="font-size:28px;margin:0 0 16px;">ĐĂNG KÝ</h1>

  <?php if ($err): ?>
    <div style="background:#ffe8e8;border:1px solid #f5b5b5;color:#b10000;padding:10px 12px;border-radius:8px;margin-bottom:12px;">
      <?= htmlspecialchars($err) ?>
    </div>
  <?php endif; ?>

  <form action="?r=register" method="post"
        style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;">

    <!-- Mỗi trường một hàng, full width -->
    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Tên đăng nhập <span style="color:#d00">*</span></label>
      <input type="text" name="username" required
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Email <span style="color:#d00">*</span></label>
      <input type="email" name="email" required
             value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Mật khẩu <span style="color:#d00">*</span></label>
      <input type="password" name="password" required
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Xác nhận mật khẩu <span style="color:#d00">*</span></label>
      <input type="password" name="confirm_password" required
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Họ tên</label>
      <input type="text" name="full_name"
             value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Số điện thoại</label>
      <input type="text" name="phone"
             value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Địa chỉ</label>
      <textarea name="address" rows="3"
                style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
    </div>

    <div style="display:flex;align-items:center;gap:12px;margin-top:8px;">
      <button type="submit"
              style="padding:12px 18px;border:none;border-radius:8px;background:#111;color:#fff;font-weight:700;cursor:pointer;">
        ĐĂNG KÝ
      </button>
      <a href="?r=login" style="text-decoration:none;">Đã có tài khoản? Đăng nhập</a>
    </div>
  </form>
</section>
