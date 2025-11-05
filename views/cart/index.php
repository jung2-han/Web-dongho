<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Chỉ include header gốc 1 lần
$HEADER = dirname(__DIR__, 2) . '/header.php';
if (file_exists($HEADER)) require_once $HEADER;

// fallback asset() nếu cần
if (!function_exists('asset')) {
  function asset(string $path): string {
    $base = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return rtrim($base, '/') . '/' . ltrim($path, '/');
  }
}

$items = $items ?? [];
$total = $total ?? 0;
?>
<h2 class="section-title">Giỏ hàng</h2>

<?php if (!$items): ?>
  <p>Giỏ hàng đang trống.</p>
<?php else: ?>
<div class="container cart-page-wrap" style="padding:8px 0;">
  <div class="cart-table" style="border:1px solid #eee;border-radius:8px;padding:8px;">
  <div class="cart-header" style="display:flex;align-items:center;padding:10px 14px;font-weight:bold;background:#f8f9fa;color:#111;border-radius:8px 8px 0 0;margin:-8px -8px 8px -8px;">
      <div style="width:80px;text-align:center;">STT</div>
      <div style="width:120px;text-align:center;">Hình Ảnh</div>
      <div style="flex:1;min-width:200px;text-align:left;padding-left:14px;">Tên Sản Phẩm</div>
      <div style="width:140px;text-align:center;">Giá</div>
      <div style="width:120px;text-align:center;">Số Lượng</div>
      <div style="width:140px;text-align:center;">Thành Tiền</div>
      <div style="width:100px;text-align:center;">Thao tác</div>
    </div>
    <?php foreach ($items as $index => $it): ?>
    <?php
      $pid   = (int)($it['id'] ?? $it['product_id'] ?? 0);
      $name  = $it['name'] ?? ('#'.$pid);
      $price = (float)($it['price'] ?? 0);
      $qty   = (int)($it['qty'] ?? $it['quantity'] ?? 1);

      // ẢNH: thử nối đuôi tự động .jpg → .png → .webp → placeholder
  $imgKey = trim((string)($it['image'] ?? $it['image_url'] ?? $it['main_image'] ?? ''));
      $imgDir = 'public/uploads/products/';
      $tries  = [];
      if ($imgKey !== '') {
        if (strpos($imgKey, '.') !== false) $tries[] = $imgKey;
        else $tries = [$imgKey.'.jpg', $imgKey.'.png', $imgKey.'.webp'];
      }
      $tries[] = 'placeholder.jpg';
      $src0    = asset($imgDir . $tries[0]);
      $fallbacks = array_map(fn($f)=>asset($imgDir.$f), array_slice($tries,1));
      $imgId = 'cartimg_'.$pid;
    ?>
  <div class="cart-row" style="display:flex;align-items:center;padding:12px 14px;border:1px solid #f1f1f1;border-radius:8px;margin-bottom:10px;background:#fff;">
      <div style="width:80px;text-align:center;"><?= $index + 1 ?></div>
      <div style="width:120px;text-align:center;display:flex;align-items:center;justify-content:center;">
        <a href="?r=product&id=<?= $pid ?>" class="thumb" style="width:84px;height:84px;display:inline-block;background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;">
          <img id="<?= $imgId ?>" src="<?= $src0 ?>" alt="<?= htmlspecialchars($name) ?>" style="width:100%;height:100%;object-fit:contain;">
      </a>
      <script>
        (function(){
          var el = document.getElementById('<?= $imgId ?>');
          var fall = <?= json_encode($fallbacks, JSON_UNESCAPED_SLASHES) ?>;
          var i=0;
          el.onerror = function(){ if(i < fall.length){ el.src = fall[i++]; } else { el.onerror = null; } };
        })();
      </script>

      </div>

      <div class="name" style="flex:1;min-width:200px;display:flex;align-items:center;">
        <a href="?r=product&id=<?= $pid ?>" class="pname" style="font-weight:700;text-decoration:none;color:inherit;display:block;"><?= htmlspecialchars($name) ?></a>
      </div>

  <div class="price" style="width:140px;text-align:center;color:#222;"><?= number_format($price) ?> đ</div>

      <div class="qty" style="width:120px;text-align:center;display:flex;align-items:center;justify-content:center;">
        <div style="display:inline-flex;align-items:center;gap:6px;justify-content:center;">
          <button type="button" class="btn-qty dec" data-id="<?= $pid ?>" style="width:28px;height:28px;border:1px solid #ddd;border-radius:6px;background:#fff;">−</button>
          <input name="qty[<?= $pid ?>]" value="<?= $qty ?>" data-id="<?= $pid ?>" class="qty-input" style="width:40px;text-align:center;padding:4px;border:1px solid #ddd;border-radius:6px;">
          <button type="button" class="btn-qty inc" data-id="<?= $pid ?>" style="width:28px;height:28px;border:1px solid #ddd;border-radius:6px;background:#fff;">+</button>
        </div>
      </div>

      <?php $line_total = $price * $qty; ?>
  <div class="line-total" style="width:140px;text-align:center;font-weight:700;"><?= number_format($line_total) ?> đ</div>

      <div class="rm" style="width:100px;text-align:center;">
        <a class="btn danger" href="?r=cart/remove&id=<?= $pid ?>" onclick="return confirm('Xoá sản phẩm này khỏi giỏ?')" style="display:inline-block;padding:6px 12px;border-radius:6px;background:#dc2626;border-color:#b91c1c;color:#fff;text-decoration:none;">Xóa</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="cart-total container" style="margin-top:12px;display:flex;align-items:center;justify-content:flex-end;padding:15px 0;">
  <div style="margin-right:20px;"><b>Tổng cộng:</b> <?= number_format($total) ?> đ</div>
  <a class="btn primary" href="?r=checkout">TIẾN HÀNH THANH TOÁN</a>
</div>
<?php endif; ?>

<?php
$FOOT = dirname(__DIR__, 2) . '/footer.php';
if (file_exists($FOOT)) require_once $FOOT;

?><script>
  (function(){
    function updateLineTotal(id, qty){
      var priceEl = document.querySelector('.cart-row .price') || null;
      // find the specific row by matching remove link href
      var row = document.querySelector('.btn-qty[data-id="'+id+'"]').closest('.cart-row');
      if (!row) return;
      var priceText = row.querySelector('.price').textContent || '';
      var price = parseFloat(priceText.replace(/[^0-9\.\-]/g, '')) || 0;
      var lt = price * qty;
      var ltEl = row.querySelector('.line-total');
      if (ltEl) ltEl.textContent = lt.toLocaleString('vi-VN') + ' đ';
    }

    function postUpdate(id, qty){
      var form = document.createElement('form');
      form.method = 'post';
      form.action = '?r=cart/update';
      var i1 = document.createElement('input'); i1.type='hidden'; i1.name='id'; i1.value = id; form.appendChild(i1);
      var i2 = document.createElement('input'); i2.type='hidden'; i2.name='qty'; i2.value = qty; form.appendChild(i2);
      document.body.appendChild(form);
      form.submit();
    }

    document.querySelectorAll('.btn-qty.inc').forEach(function(b){
      b.addEventListener('click', function(){
  var id = this.dataset.id;
  var el = document.querySelector('.qty-input[data-id="'+id+'"]');
  if (!el) return;
  var v = parseInt(el.value)||0; v = v + 1; el.value = v;
  updateLineTotal(id, v);
  postUpdate(id, v);
      });
    });

    document.querySelectorAll('.btn-qty.dec').forEach(function(b){
      b.addEventListener('click', function(){
  var id = this.dataset.id;
  var el = document.querySelector('.qty-input[data-id="'+id+'"]');
  if (!el) return;
  var v = parseInt(el.value)||0; v = Math.max(0, v - 1); el.value = v;
  updateLineTotal(id, v);
  postUpdate(id, v);
      });
    });

    // submit on blur or Enter
    document.querySelectorAll('.qty-input').forEach(function(inp){
      inp.addEventListener('blur', function(){
        var id = this.dataset.id; var v = parseInt(this.value)||0; if (v<0) v=0; this.value=v; updateLineTotal(id, v); postUpdate(id, v);
      });
      inp.addEventListener('keydown', function(e){ if (e.key === 'Enter') { e.preventDefault(); this.blur(); } });
    });
  })();
</script>

<?php
