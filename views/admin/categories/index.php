<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Get database connection from controller
global $db;

// Check admin role
$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);
$stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$role = $stmt->fetchColumn();

if ($role !== 'admin') {
    header('Location: ?r=');
    exit;
}

// Get categories list is already loaded in $cats variable
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Quản lý danh mục</h1>
        <button onclick="openAddModal()" class="btn-primary">Thêm danh mục</button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cats as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['id']) ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td><?= htmlspecialchars($cat['description']) ?></td>
                    <td>
                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($cat)) ?>)" class="btn-edit">Sửa</button>
                        <button onclick="confirmDelete(<?= $cat['id'] ?>)" class="btn-delete">Xóa</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="categoryModal" class="modal" style="display:none;">
    <div class="modal-content">
        <h2 id="modalTitle">Thêm danh mục</h2>
        <form id="categoryForm" onsubmit="submitCategory(event)">
            <input type="hidden" id="categoryId" name="id">
            <div class="form-group">
                <label for="categoryName">Tên danh mục:</label>
                <input type="text" id="categoryName" name="name" required>
            </div>
            <div class="form-group">
                <label for="categoryDesc">Mô tả:</label>
                <textarea id="categoryDesc" name="description"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Lưu</button>
                <button type="button" onclick="closeModal()" class="btn-secondary">Hủy</button>
            </div>
        </form>
    </div>
</div>

<style>
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }
.btn-primary { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
.btn-edit, .btn-delete { padding: 4px 8px; margin: 0 4px; border-radius: 4px; cursor: pointer; }
.btn-edit { background: #28a745; color: #fff; border: none; }
.btn-delete { background: #dc3545; color: #fff; border: none; }
.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; }
.modal-content { background: #fff; padding: 20px; border-radius: 8px; width: 100%; max-width: 500px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; }
.form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
.btn-secondary { padding: 8px 16px; background: #6c757d; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
</style>

<script>
const modal = document.getElementById('categoryModal');
const form = document.getElementById('categoryForm');
let originalData = {};

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Thêm danh mục';
    form.reset();
    document.getElementById('categoryId').value = '';
    modal.style.display = 'flex';
}

function openEditModal(category) {
    document.getElementById('modalTitle').textContent = 'Sửa danh mục';
    document.getElementById('categoryId').value = category.id;
    document.getElementById('categoryName').value = category.name;
    document.getElementById('categoryDesc').value = category.description;
    originalData = {...category};
    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
    form.reset();
}

function hasChanges() {
    const id = document.getElementById('categoryId').value;
    if (!id) return true; // New category
    
    const currentData = {
        name: document.getElementById('categoryName').value,
        description: document.getElementById('categoryDesc').value
    };
    
    return currentData.name !== originalData.name || 
           currentData.description !== originalData.description;
}

async function submitCategory(e) {
    e.preventDefault();
    
    const id = document.getElementById('categoryId').value;
    const isEdit = !!id;
    
    if (isEdit && !hasChanges()) {
        alert('Thông tin chưa được thay đổi');
        return;
    }
    
    if (isEdit && !confirm('Bạn có chắc muốn sửa thông tin này không?')) {
        return;
    }
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch('?r=admin/category/save', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(isEdit ? 'Sửa danh mục thành công!' : 'Thêm danh mục thành công!');
            location.reload();
        } else {
            alert(result.message || 'Có lỗi xảy ra');
        }
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra');
    }
}

function confirmDelete(id) {
    if (confirm('Bạn có chắc muốn xóa danh mục này không?')) {
        fetch('?r=admin/category/del', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Xóa danh mục thành công!');
                location.reload();
            } else {
                alert(result.message || 'Có lỗi xảy ra');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Có lỗi xảy ra');
        });
    }
}

// Close modal when clicking outside
modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
});
</script>
