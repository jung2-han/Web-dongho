<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Check admin role
$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);
$stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$role = $stmt->fetchColumn();

if ($role !== 'admin') {
    header('Location: ?r=');
    exit;
}

// Ensure a base URL is available (use session value set in index.php or derive from SCRIPT_NAME)
$BASE_URL = $_SESSION['BASE_URL'] ?? rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($BASE_URL === '/' || $BASE_URL === '.') $BASE_URL = '';
$BASE = $BASE_URL; // some views use $BASE
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Quản lý sản phẩm</h1>
        <button onclick="openAddModal()" class="btn-primary">Thêm sản phẩm</button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Kho</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['id']) ?></td>
                    <td>
                        <div class="product-info">
                            <?php
                                // Determine image src: if image field is an absolute URL use it, otherwise use uploads path; fall back to placeholder
                                $img = $r['image'] ?? '';
                                $imgSrc = '';
                                if ($img) {
                                    if (preg_match('/^https?:\/\//', $img)) {
                                        $imgSrc = $img;
                                    } else {
                                        $imgSrc = ($BASE_URL ?: '') . '/public/uploads/products/' . rawurlencode(basename($img));
                                    }
                                } else {
                                    $imgSrc = ($BASE_URL ?: '') . '/public/uploads/products/placeholder.jpg';
                                }
                            ?>
                            <img src="<?= htmlspecialchars($imgSrc) ?>" class="product-img" alt="<?= htmlspecialchars($r['name']) ?>">
                            <div>
                                <div class="product-name"><?= htmlspecialchars($r['name']) ?></div>
                                <div class="product-desc"><?= htmlspecialchars(substr($r['description'], 0, 100)) ?>...</div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($r['category'] ?? '-') ?></td>
                    <td><?= number_format($r['price']) ?> ₫</td>
                    <td><?= (int)$r['stock'] ?></td>
                    <td>
                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($r)) ?>)" class="btn-edit">Sửa</button>
                        <button onclick="confirmDelete(<?= $r['id'] ?>)" class="btn-delete">Xóa</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="productModal" class="modal" style="display:none;">
    <div class="modal-content">
        <h2 id="modalTitle">Thêm sản phẩm</h2>
        <form id="productForm" onsubmit="submitProduct(event)" enctype="multipart/form-data">
            <input type="hidden" id="productId" name="id">
            
            <div class="form-group">
                <label for="productName">Tên sản phẩm:</label>
                <input type="text" id="productName" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="productDesc">Mô tả:</label>
                <textarea id="productDesc" name="description" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label for="productCategory">Danh mục:</label>
                <select id="productCategory" name="category_id" required>
                    <?php
                    $cats = (new Category($db))->all();
                    foreach($cats as $cat): 
                    ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="productPrice">Giá (₫):</label>
                <input type="number" id="productPrice" name="price" required min="0">
            </div>
            
            <div class="form-group">
                <label for="productStock">Số lượng kho:</label>
                <input type="number" id="productStock" name="stock" required min="0">
            </div>
            
            <div class="form-group">
                <label for="productImage">Hình ảnh:</label>
                <div class="image-input">
                    <input type="text" id="productImageUrl" name="image_url" placeholder="URL ảnh (tùy chọn)">
                    <div class="or">hoặc</div>
                    <input type="file" id="productImage" name="image" accept="image/*">
                    <div id="imagePreview"></div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Lưu</button>
                <button type="button" onclick="closeModal()" class="btn-secondary">Hủy</button>
            </div>
        </form>
    </div>
</div>

<style>
.table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }

.product-info { display: flex; align-items: center; gap: 15px; }
.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
.product-name { font-weight: bold; margin-bottom: 4px; }
.product-desc { color: #666; font-size: 0.9em; }

.btn-primary { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
.btn-edit, .btn-delete { padding: 4px 8px; margin: 0 4px; border-radius: 4px; cursor: pointer; }
.btn-edit { background: #28a745; color: #fff; border: none; }
.btn-delete { background: #dc3545; color: #fff; border: none; }

.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; }
.modal-content { background: #fff; padding: 20px; border-radius: 8px; width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; }

.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
.form-group input:not([type="file"]), .form-group textarea, .form-group select { 
    width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;
}

.image-input { border: 2px dashed #ddd; padding: 15px; border-radius: 4px; }
.image-input .or { text-align: center; margin: 10px 0; color: #666; }
#imagePreview img { max-width: 200px; max-height: 200px; margin-top: 10px; }

.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
.btn-secondary { padding: 8px 16px; background: #6c757d; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
</style>

<script>
// expose PHP base url to JS safely
const BASE_URL = <?= json_encode($BASE_URL) ?>;
const modal = document.getElementById('productModal');
const form = document.getElementById('productForm');
const imagePreview = document.getElementById('imagePreview');
const imageUrlInput = document.getElementById('productImageUrl');
const imageFileInput = document.getElementById('productImage');
let originalData = {};

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Thêm sản phẩm';
    form.reset();
    document.getElementById('productId').value = '';
    imagePreview.innerHTML = '';
    modal.style.display = 'flex';
}

function openEditModal(product) {
    document.getElementById('modalTitle').textContent = 'Sửa sản phẩm';
    document.getElementById('productId').value = product.id;
    document.getElementById('productName').value = product.name;
    document.getElementById('productDesc').value = product.description;
    document.getElementById('productCategory').value = product.category_id;
    document.getElementById('productPrice').value = product.price;
    document.getElementById('productStock').value = product.stock;
    
    if (product.image) {
        imagePreview.innerHTML = `<img src="${BASE_URL}/public/uploads/products/${product.image}">`;
    }
    
    originalData = {...product};
    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
    form.reset();
    imagePreview.innerHTML = '';
}

async function submitProduct(e) {
    e.preventDefault();
    
    const id = document.getElementById('productId').value;
    const isEdit = !!id;
    
    if (isEdit && !confirm('Bạn có chắc muốn sửa thông tin này không?')) {
        return;
    }
    
    const formData = new FormData(form);
    
    // If image URL is provided but no file is selected, download the image
    const imageUrl = imageUrlInput.value;
    if (imageUrl && !imageFileInput.files.length) {
        try {
            const response = await fetch(imageUrl);
            const blob = await response.blob();
            formData.set('image', blob, 'image.jpg');
        } catch (err) {
            console.error('Error downloading image:', err);
            alert('Không thể tải ảnh từ URL. Vui lòng kiểm tra lại URL hoặc tải ảnh trực tiếp.');
            return;
        }
    }
    
    try {
        const response = await fetch('?r=admin/product/save', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            window.createToast('success', isEdit ? 'Sửa sản phẩm thành công!' : 'Thêm sản phẩm thành công!');
            setTimeout(() => location.reload(), 800);
        } else {
            window.createToast('error', result.message || 'Có lỗi xảy ra');
        }
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra');
    }
}

function confirmDelete(id) {
    if (confirm('Bạn có chắc muốn xóa sản phẩm này không?')) {
        fetch('?r=admin/product/del', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                window.createToast('success', 'Xóa sản phẩm thành công!');
                setTimeout(() => location.reload(), 800);
            } else {
                window.createToast('error', result.message || 'Có lỗi xảy ra');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Có lỗi xảy ra');
        });
    }
}

// Image preview
imageFileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.innerHTML = `<img src="${e.target.result}">`;
        }
        reader.readAsDataURL(file);
        imageUrlInput.value = ''; // Clear URL input when file is selected
    }
});

imageUrlInput.addEventListener('input', function(e) {
    const url = e.target.value;
    if (url) {
        imagePreview.innerHTML = `<img src="${url}">`;
        imageFileInput.value = ''; // Clear file input when URL is entered
    }
});

// Close modal when clicking outside
modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
});
</script>
