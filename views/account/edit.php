<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$u = $u ?? ($_SESSION['user'] ?? []);
?>
<section class="container" style="max-width:960px;margin:24px auto;">
  <h2 style="text-align:center;margin-bottom:16px;">Sửa tài khoản</h2>

  <?php if (!empty($_SESSION['flash'])): ?>
    <script>
      (function(){
        const f = <?= json_encode($_SESSION['flash']) ?>;
        if (Array.isArray(f)) {
          f.forEach(item => {
            try { window.createToast(item.type || 'info', item.text || ''); } catch(e) { console.log(e); }
          });
        }
      })();
    </script>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <form action="?r=account/update" method="post"
        style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;">
    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Họ tên</label>
      <input type="text" name="full_name" value="<?= htmlspecialchars($u['full_name'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Email</label>
      <input type="email" name="email" value="<?= htmlspecialchars($u['email'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Số điện thoại</label>
      <input type="text" name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
    </div>

    <div style="margin-bottom:12px;">
      <label style="display:block;margin-bottom:6px;">Địa chỉ</label>
      <textarea name="address" rows="3"
                style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"><?= htmlspecialchars($u['address'] ?? '') ?></textarea>
    </div>

    <hr style="margin:16px 0;border:none;border-top:1px dashed #e5e5e5;">
    <h3 style="margin:0 0 10px;">Đổi mật khẩu (tuỳ chọn)</h3>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <div>
        <label style="display:block;margin-bottom:6px;">Mật khẩu hiện tại</label>
        <input type="password" name="current_password"
               style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
      </div>
      <div>
        <label style="display:block;margin-bottom:6px;">Mật khẩu mới</label>
        <input type="password" name="new_password"
               style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
      </div>
      <div>
        <label style="display:block;margin-bottom:6px;">Xác nhận mật khẩu mới</label>
        <input type="password" name="confirm_password"
               style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
      </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
      <button type="submit"
              style="padding:10px 14px;border:none;border-radius:8px;background:#111;color:#fff;cursor:pointer;">
        Lưu thay đổi
      </button>
      <a href="?r=account" style="padding:10px 14px;border:1px solid #ddd;border-radius:8px;text-decoration:none;">Hủy</a>
    </div>
  </form>
</section>
