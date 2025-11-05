<h2 class="section-title"><?= $p?'Sửa':'Thêm' ?> sản phẩm</h2>
<form method="post" action="/?r=admin/product/save" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= (int)($p['id']??0) ?>">
  <input name="name" placeholder="Tên" value="<?= htmlspecialchars($p['name']??'') ?>" required>
  <textarea name="description" placeholder="Mô tả"><?= htmlspecialchars($p['description']??'') ?></textarea>
  <input name="price" type="number" step="0.01" placeholder="Giá" value="<?= htmlspecialchars($p['price']??'') ?>" required>
  <input name="stock" type="number" placeholder="Tồn kho" value="<?= htmlspecialchars($p['stock']??0) ?>">
  <div style="margin:8px 0;">
    <label>Ảnh sản phẩm (file):</label>
    <input type="file" name="image" accept="image/*">
  </div>
  <input name="image_url" placeholder="Tên file ảnh hoặc URL (tùy chọn)" value="<?= htmlspecialchars($p['image']??'') ?>">
  <select name="category_id">
    <option value="">-- Danh mục --</option>
    <?php foreach($cats as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= (!empty($p['category_id']) && $p['category_id']==$c['id'])?'selected':'' ?>>
        <?= htmlspecialchars($c['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button class="btn primary">Lưu</button>
</form>
