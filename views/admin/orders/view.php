<h2 style="text-align:center;margin-bottom:30px;color:#333;font-size:24px;">Chi tiết đơn hàng #<?= (int)$_GET['id'] ?></h2>

<div style="max-width:800px;margin:0 auto;padding:20px;">
  <?php
  $stmt = $db->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?");
  $stmt->execute([(int)$_GET['id']]);
  $order = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$order) {
    echo "<p>Không tìm thấy đơn hàng.</p>";
    return;
  }

  $statuses = [
    'pending' => 'Chờ xác nhận',
    'processing' => 'Đang xử lý',
    'shipped' => 'Đang giao hàng',
    'delivered' => 'Đã giao hàng',
    'cancelled' => 'Đã hủy'
  ];
  ?>

  <div style="background:#fff;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);padding:20px;margin-bottom:20px;">
    <h3 style="margin:0 0 15px;color:#00703c;font-size:18px;">Thông tin đơn hàng</h3>
    <div style="display:grid;grid-template-columns:repeat(2, 1fr);gap:15px;">
      <div>
        <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></p>
        <p><strong>Trạng thái:</strong> <?= $statuses[$order['status']] ?? $order['status'] ?></p>
        <p><strong>Tổng tiền:</strong> <?= number_format($order['total_amount']) ?> đ</p>
      </div>
      <div>
        <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
      </div>
    </div>

    <?php if (!empty($order['shipping_address'])): ?>
    <div style="margin-top:15px;">
      <p><strong>Địa chỉ giao hàng:</strong></p>
      <p style="margin-top:5px;"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
    </div>
    <?php endif; ?>
  </div>

  <div style="background:#fff;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);padding:20px;margin-bottom:20px;">
    <h3 style="margin:0 0 15px;color:#00703c;font-size:18px;">Sản phẩm đã đặt</h3>
    <div style="border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:10px;font-weight:bold;">
      <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:10px;">
        <div>Tên sản phẩm</div>
        <div style="text-align:center;">Số lượng</div>
        <div style="text-align:right;">Đơn giá</div>
        <div style="text-align:right;">Thành tiền</div>
      </div>
    </div>

    <?php foreach ($items as $it): ?>
    <div style="padding:10px 0;border-bottom:1px solid #eee;">
      <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:10px;">
        <div><?= htmlspecialchars($it['name']) ?></div>
        <div style="text-align:center;"><?= (int)$it['quantity'] ?></div>
        <div style="text-align:right;"><?= number_format($it['price']) ?> đ</div>
        <div style="text-align:right;"><?= number_format($it['price'] * $it['quantity']) ?> đ</div>
      </div>
    </div>
    <?php endforeach; ?>

    <div style="margin-top:15px;text-align:right;font-weight:bold;font-size:18px;">
      Tổng cộng: <?= number_format($order['total_amount']) ?> đ
    </div>
  </div>

  <div style="text-align:center;margin-top:20px;">
    <button onclick="window.location.href='?r=admin/orders'" class="btn-primary" style="padding:10px 20px;background:#00703c;color:#fff;border:none;border-radius:5px;cursor:pointer;">
      ← Quay lại danh sách đơn hàng
    </button>
  </div>
</div>
