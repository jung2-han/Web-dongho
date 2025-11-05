<?php $pageTitle = "Thanh toán"; ?>

<?php if (empty($items)): ?>
  <p>Giỏ hàng đang trống.</p>
<?php else: ?>

<div class="checkout-container">
  <div class="checkout-left">
    <div class="checkout-section">
      <h3>THÔNG TIN THANH TOÁN</h3>
      <form method="post" action="?r=checkout/submit" class="checkout-form">
        <div class="form-row">
          <div class="form-group">
            <label>Tên *</label>
            <input type="text" name="name" required>
          </div>
        </div>

        <div class="form-group">
          <label>Quốc gia *</label>
          <select name="country" required>
            <option value="VN">Việt Nam</option>
          </select>
        </div>

        <div class="form-group">
          <label>Địa chỉ *</label>
          <input type="text" name="shipping_address" required>
        </div>

        <div class="form-group">
          <label>Tỉnh / Thành phố *</label>
          <input type="text" name="city" required>
        </div>

        <div class="form-group">
          <label>Số điện thoại *</label>
          <input type="tel" name="phone" required>
        </div>

        <div class="form-group">
          <label>Địa chỉ email *</label>
          <input type="email" name="email" required>
        </div>

        <h3 class="payment-title">PHƯƠNG THỨC THANH TOÁN</h3>
        
        <div class="payment-methods">
          <label class="payment-method">
            <input type="radio" name="payment_method" value="bank" checked>
            <span class="checkmark"></span>
            <span class="method-content">
              <span class="method-title">Chuyển khoản ngân hàng</span>
              <span class="method-desc">Chuyển khoản đến STK: 0123456789 - NGUYEN DUNG - Vietcombank</span>
            </span>
          </label>

          <label class="payment-method">
            <input type="radio" name="payment_method" value="visa">
            <span class="checkmark"></span>
            <span class="method-content">
              <span class="method-title">Thẻ tín dụng/ghi nợ</span>
              <span class="method-desc">Thanh toán qua cổng VISA</span>
            </span>
          </label>

          <label class="payment-method">
            <input type="radio" name="payment_method" value="momo">
            <span class="checkmark"></span>
            <span class="method-content">
              <span class="method-title">Ví MoMo</span>
              <span class="method-desc">Thanh toán qua ví điện tử MoMo</span>
            </span>
          </label>
        </div>

        <button type="submit" class="checkout-button">ĐẶT HÀNG</button>
      </form>
    </div>
  </div>

  <div class="checkout-right">
    <div class="order-summary">
      <h3>ĐƠN HÀNG CỦA BẠN</h3>
      <table class="order-table">
        <thead>
          <tr>
            <th>SẢN PHẨM</th>
            <th>TỔNG</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?> × <?= (int)($item['qty'] ?? $item['quantity'] ?? 1) ?></td>
            <td><?= number_format((float)($item['price'] ?? 0) * (int)($item['qty'] ?? $item['quantity'] ?? 1)) ?> đ</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="shipping">
            <td>Giao hàng</td>
            <td>Giao hàng miễn phí</td>
          </tr>
          <tr class="order-total">
            <td><strong>Tổng</strong></td>
            <td><strong><?= number_format((float)($total ?? 0)) ?> đ</strong></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<style>
.checkout-container {
  display: flex;
  gap: 30px;
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.checkout-left {
  flex: 2;
}

.checkout-right {
  flex: 1;
}

.checkout-section h3,
.order-summary h3 {
  font-size: 18px;
  margin-bottom: 20px;
  padding-bottom: 10px;
  border-bottom: 2px solid #eee;
}

.checkout-form .form-group {
  margin-bottom: 15px;
}

.checkout-form label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
}

.checkout-form input,
.checkout-form select {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.payment-methods {
  margin: 20px 0;
}

.payment-method {
  display: block;
  padding: 15px;
  border: 1px solid #ddd;
  margin-bottom: 10px;
  border-radius: 4px;
  cursor: pointer;
}

.payment-method:hover {
  background-color: #f9f9f9;
}

.method-content {
  display: block;
  margin-left: 25px;
}

.method-title {
  display: block;
  font-weight: 500;
  margin-bottom: 5px;
}

.method-desc {
  display: block;
  color: #666;
  font-size: 14px;
}

.order-table {
  width: 100%;
  border-collapse: collapse;
}

.order-table th,
.order-table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
}

.order-table th {
  text-align: left;
  font-weight: 600;
}

.shipping {
  background-color: #f9f9f9;
}

.order-total {
  font-size: 16px;
}

.checkout-button {
  background-color: #d26e4b;
  color: white;
  padding: 15px 30px;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  font-weight: 600;
  width: 100%;
  margin-top: 20px;
  cursor: pointer;
}

.checkout-button:hover {
  background-color: #c35d3a;
}

@media (max-width: 768px) {
  .checkout-container {
    flex-direction: column;
  }
  
  .checkout-right {
    order: -1;
  }
}
</style>
<?php endif; ?>
