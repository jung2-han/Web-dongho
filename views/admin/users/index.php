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
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Quản lý người dùng</h1>
        <div class="toolbar">
            <input type="text" id="searchUser" placeholder="Tìm kiếm người dùng..." onkeyup="searchUsers()">
            <button onclick="openAddModal()" class="btn-primary">Thêm người dùng</button>
        </div>
    </div>

    <div class="role-summary">
        <div class="summary-box">
            <h3>Tổng số người dùng</h3>
            <div class="amount" id="totalUsers">0</div>
        </div>
        <div class="summary-box">
            <h3>Admin</h3>
            <div class="amount" id="adminCount">0</div>
        </div>
        <div class="summary-box">
            <h3>User</h3>
            <div class="amount" id="userCount">0</div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>Quyền</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <select onchange="updateUserRole(<?= $u['id'] ?>, this.value)" 
                                class="role-select" 
                                <?= $u['id'] == $user_id ? 'disabled' : '' ?>>
                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td>
                    <td>
                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($u)) ?>)" 
                                class="btn-edit">Sửa</button>
                        <?php if ($u['id'] != $user_id): ?>
                        <button onclick="confirmDelete(<?= $u['id'] ?>)" 
                                class="btn-delete">Xóa</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="userModal" class="modal" style="display:none;">
    <div class="modal-content">
        <h2 id="modalTitle">Thêm người dùng</h2>
        <form id="userForm" onsubmit="submitUser(event)">
            <input type="hidden" id="userId" name="id">
            
            <div class="form-group">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="role">Quyền:</label>
                <select id="role" name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password">
                <small class="form-text">Để trống nếu không muốn thay đổi mật khẩu</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Lưu</button>
                <button type="button" onclick="closeModal()" class="btn-secondary">Hủy</button>
            </div>
        </form>
    </div>
</div>

<style>
.toolbar {
    display: flex;
    gap: 10px;
    align-items: center;
}

#searchUser {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    min-width: 250px;
}

.role-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 2rem;
}

.summary-box {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}

.summary-box h3 {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.summary-box .amount {
    font-size: 1.8rem;
    font-weight: bold;
    margin: 10px 0;
}

.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }

.role-select {
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.btn-primary { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
.btn-edit, .btn-delete { padding: 4px 8px; margin: 0 4px; border-radius: 4px; cursor: pointer; }
.btn-edit { background: #28a745; color: #fff; border: none; }
.btn-delete { background: #dc3545; color: #fff; border: none; }

.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; }
.modal-content { background: #fff; padding: 20px; border-radius: 8px; width: 100%; max-width: 500px; }

.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; }
.form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
.form-text { color: #6c757d; font-size: 0.85em; margin-top: 4px; }

.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
.btn-secondary { padding: 8px 16px; background: #6c757d; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
</style>

<script>
const modal = document.getElementById('userModal');
const form = document.getElementById('userForm');
let originalData = {};

// Update user counts
function updateCounts() {
    const users = Array.from(document.querySelectorAll('.table tbody tr'));
    const adminCount = users.filter(tr => tr.querySelector('.role-select').value === 'admin').length;
    const userCount = users.filter(tr => tr.querySelector('.role-select').value === 'user').length;
    
    document.getElementById('totalUsers').textContent = users.length;
    document.getElementById('adminCount').textContent = adminCount;
    document.getElementById('userCount').textContent = userCount;
}

function searchUsers() {
    const query = document.getElementById('searchUser').value.toLowerCase();
    const rows = document.querySelectorAll('.table tbody tr');
    
    rows.forEach(row => {
        const username = row.cells[1].textContent.toLowerCase();
        const email = row.cells[2].textContent.toLowerCase();
        row.style.display = username.includes(query) || email.includes(query) ? '' : 'none';
    });
}

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Thêm người dùng';
    form.reset();
    document.getElementById('userId').value = '';
    document.getElementById('password').required = true;
    modal.style.display = 'flex';
}

function openEditModal(user) {
    document.getElementById('modalTitle').textContent = 'Sửa thông tin người dùng';
    document.getElementById('userId').value = user.id;
    document.getElementById('username').value = user.username;
    document.getElementById('email').value = user.email;
    document.getElementById('role').value = user.role;
    document.getElementById('password').required = false;
    
    originalData = {...user};
    modal.style.display = 'flex';
}

function closeModal() {
    modal.style.display = 'none';
    form.reset();
}

async function updateUserRole(id, newRole) {
    if (!confirm('Bạn có chắc muốn thay đổi quyền của người dùng này không?')) {
        location.reload();
        return;
    }
    
    try {
        const response = await fetch('?r=admin/user/update-role', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}&role=${newRole}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            updateCounts();
        } else {
            alert(result.message || 'Có lỗi xảy ra');
            location.reload();
        }
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra');
        location.reload();
    }
}

async function submitUser(e) {
    e.preventDefault();
    
    const id = document.getElementById('userId').value;
    const isEdit = !!id;
    
    if (isEdit && !confirm('Bạn có chắc muốn sửa thông tin người dùng này không?')) {
        return;
    }
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch('?r=admin/user/save', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(isEdit ? 'Sửa thông tin thành công!' : 'Thêm người dùng thành công!');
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
    if (confirm('Bạn có chắc muốn xóa người dùng này không?')) {
        fetch('?r=admin/user/del', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Xóa người dùng thành công!');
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

// Initialize counts
updateCounts();
</script>
