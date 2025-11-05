<h2 class="section-title">Bảng điều khiển</h2>
<div class="grid">
  <div class="card"><div class="name">Doanh thu</div><div class="price"><?= number_format($rev['revenue']) ?> ₫</div></div>
  <div class="card"><div class="name">Đơn theo trạng thái</div>
    <?php foreach($byS as $s): ?><div><?= htmlspecialchars($s['status']) ?>: <?= (int)$s['c'] ?></div><?php endforeach; ?>
  </div>
  <div class="card"><div class="name">Tồn kho</div><div><?= (int)$stock['s'] ?> sp</div></div>
</div>
