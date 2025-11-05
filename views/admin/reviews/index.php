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
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Quản lý đánh giá</h1>
        <button onclick="deleteSelected()" class="btn-delete">Xóa đã chọn</button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll" onchange="toggleAllCheckboxes(this)">
                    </th>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Đánh giá</th>
                    <th>Bình luận</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $r): ?>
                <tr>
                    <td>
                        <input type="checkbox" class="review-checkbox" value="<?= $r['id'] ?>">
                    </td>
                    <td style="width:80px;font-weight:600;color:#666;">#<?= htmlspecialchars($r['id']) ?></td>
                    <td><?= htmlspecialchars($r['product']) ?></td>
                    <td>
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= $i <= $r['rating'] ? 'filled' : '' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($r['comment']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                    <td>
                        <button onclick="deleteReview(<?= $r['id'] ?>)" class="btn-delete">Xóa</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }

.stars { color: #ffc107; }
.star { font-size: 1.2rem; }
.star.filled { color: #ffc107; }
.star:not(.filled) { color: #e4e5e9; }

.btn-delete {
    padding: 4px 12px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-delete:hover {
    background: #c82333;
}

input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
}
</style>

<script>
function toggleAllCheckboxes(source) {
    const checkboxes = document.querySelectorAll('.review-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = source.checked);
}

function getSelectedReviews() {
    const checkboxes = document.querySelectorAll('.review-checkbox:checked');
    return Array.from(checkboxes).map(cb => cb.value);
}

function deleteReview(id) {
    if (confirm('Bạn có chắc muốn xóa đánh giá này không?')) {
        deleteReviews([id]);
    }
}

function deleteSelected() {
    const selected = getSelectedReviews();
    if (selected.length === 0) {
        alert('Vui lòng chọn đánh giá để xóa');
        return;
    }
    
    if (confirm(`Bạn có chắc muốn xóa ${selected.length} đánh giá đã chọn không?`)) {
        deleteReviews(selected);
    }
}

async function deleteReviews(ids) {
    try {
        const response = await fetch('?r=admin/review/del', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ ids })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Xóa đánh giá thành công!');
            location.reload();
        } else {
            alert(result.message || 'Có lỗi xảy ra');
        }
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra');
    }
}
</script>