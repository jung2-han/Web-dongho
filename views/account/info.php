<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Fallback an toàn nếu controller không truyền $u
if (!isset($u) || !is_array($u) || empty($u)) {
  $u = $_SESSION['user'] ?? [];
}
?>
<section class="container" style="max-width:960px;margin:24px auto;">
  <h2 style="text-align:center;margin-bottom:16px;">Thông tin tài khoản</h2>

  <div style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px;">
    <p><strong>Tên đăng nhập:</strong> <?= htmlspecialchars($u['username'] ?? '') ?></p>
    <p><strong>Họ tên:</strong> <?= htmlspecialchars($u['full_name'] ?? '') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($u['email'] ?? '') ?></p>
    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($u['phone'] ?? '') ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($u['address'] ?? '') ?></p>

    <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
      <a class="btn" href="?r=account/edit" style="padding:8px 12px;border:1px solid #ddd;border-radius:8px;text-decoration:none;">Sửa tài khoản</a>
      <a class="btn" href="?r=my-orders"   style="padding:8px 12px;border:1px solid #ddd;border-radius:8px;text-decoration:none;">Xem đơn hàng</a>
      <a class="btn" href="?r=logout"      style="padding:8px 12px;border:1px solid #ddd;border-radius:8px;text-decoration:none;">Đăng xuất</a>
    </div>
  </div>
</section>
