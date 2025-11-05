<?php
// Partial này cần $HERO, $ABOUT_TITLE (được set ở index.php)
?>
<section class="container" style="max-width:1200px;margin:32px auto;">
  <style>
    .about-grid{ display:grid; grid-template-columns: 1.1fr 1fr; gap:36px; align-items:center; }
    .about-grid img{ width:100%; height:auto; border-radius:12px; display:block; box-shadow:0 18px 45px rgba(0,0,0,.12); }
    .about-title{ font-size:40px; line-height:1.2; font-weight:800; margin:0 0 14px; }
    .about-desc{ color:#444; line-height:1.8; font-size:16px; }

    .feat-grid{ margin-top:42px; display:grid; grid-template-columns: repeat(3, 1fr); gap:26px; }
    .feat{ display:grid; grid-template-columns:56px 1fr; gap:14px; padding:14px; border:1px solid #eee; border-radius:12px; background:#fff; box-shadow:0 10px 26px rgba(0,0,0,.04); }
    .feat svg{ width:40px; height:40px; color:#222; }
    .feat h4{ margin:0; font-size:18px; font-weight:700; }
    .feat p{ margin:6px 0 0; color:#555; line-height:1.6; font-size:14px; }

    @media (max-width: 980px){ .about-grid{ grid-template-columns: 1fr; } .feat-grid{ grid-template-columns: 1fr 1fr; } }
    @media (max-width: 640px){ .feat-grid{ grid-template-columns: 1fr; } .about-title{ font-size:32px; } }
  </style>

  <div class="about-grid">
    <div>
      <img src="<?= htmlspecialchars($HERO) ?>" alt="Giới thiệu cửa hàng đồng hồ Nguyễn Dũng">
    </div>
    <div>
      <h1 class="about-title"><?= htmlspecialchars($ABOUT_TITLE ?? 'Giới thiệu') ?></h1>
      <div class="about-desc">
        <p>Cùng với sự phát triển không ngừng của thời trang thế giới, rất nhiều thương hiệu cho ra đời những mẫu đồng hồ đa dạng về phong cách, kiểu dáng, màu sắc, kích cỡ…</p>
        <p>Những chiếc đồng hồ nam cao cấp không chỉ là phụ kiện thời trang thiết yếu mà còn thể hiện gout thẩm mỹ và vị thế của phái mạnh. Tại <strong>Nguyễn Dũng</strong>, chúng tôi chọn lọc kỹ lưỡng sản phẩm chính hãng, bảo hành minh bạch cùng dịch vụ tận tâm.</p>
      </div>
    </div>
  </div>

  <div class="feat-grid">
    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="7"/><path d="M16 2l-1 3M8 2l1 3M16 22l-1-3M8 22l1-3"/></svg>
      </div>
      <div>
        <h4>Hàng chính hãng</h4>
        <p>Sản phẩm được nhập từ nhà phân phối uy tín, nguồn gốc rõ ràng.</p>
      </div>
    </div>

    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 3h18v18H3z"/><path d="M7 7h10v10H7z"/></svg>
      </div>
      <div>
        <h4>Sản phẩm mới 100%</h4>
        <p>Nguyên seal, đầy đủ phụ kiện theo tiêu chuẩn của hãng.</p>
      </div>
    </div>

    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <div>
        <h4>Bảo hành 12–24 tháng</h4>
        <p>Dịch vụ bảo hành theo chính sách hãng và hỗ trợ trọn đời sử dụng.</p>
      </div>
    </div>

    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"/></svg>
      </div>
      <div>
        <h4>Đổi trả trong 7 ngày</h4>
        <p>Đổi sản phẩm nếu lỗi nhà sản xuất theo điều kiện đi kèm.</p>
      </div>
    </div>

    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 7h13v10H3z"/><path d="M16 7h4l1 3v7h-5z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></svg>
      </div>
      <div>
        <h4>Miễn phí giao hàng</h4>
        <p>GIAO NHANH nội thành và đồng giá toàn quốc theo chính sách.</p>
      </div>
    </div>

    <div class="feat">
      <div aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.59 13.41L11 3H4v7l9.59 9.59a2 2 0 0 0 2.82 0l4.18-4.18a2 2 0 0 0 0-2.82z"/><circle cx="6.5" cy="6.5" r="1.5"/></svg>
      </div>
      <div>
        <h4>Giá cả hợp lý</h4>
        <p>Bảng giá cạnh tranh, minh bạch – nhiều ưu đãi theo mùa.</p>
      </div>
    </div>
  </div>
</section>
