<?php $pageTitle = "Tài khoản của tôi"; ?>
<h2 class="section-title">Tài khoản của tôi</h2>

<div class="account-grid">
  <a class="account-tile" href="?r=account/info">
    <div class="tile-icon">👤</div>
    <div class="tile-title">Thông tin tài khoản</div>
    <div class="tile-desc"><?= htmlspecialchars($u['full_name'] ?? $u['username'] ?? 'user') ?></div>
  </a>

  <a class="account-tile" href="?r=account/edit">
    <div class="tile-icon">✏️</div>
    <div class="tile-title">Sửa tài khoản</div>
    <div class="tile-desc">Cập nhật họ tên, email, SĐT, địa chỉ…</div>
  </a>

  <a class="account-tile" href="?r=my-orders">
    <div class="tile-icon">📦</div>
    <div class="tile-title">Xem đơn hàng</div>
    <div class="tile-desc">Theo dõi trạng thái đơn của bạn</div>
  </a>

  <a class="account-tile danger" href="?r=logout">
    <div class="tile-icon">
      <!-- icon đăng xuất -->
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
           stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <div class="tile-title">Đăng xuất</div>
    <div class="tile-desc">Thoát tài khoản của bạn</div>
  </a>
</div>
