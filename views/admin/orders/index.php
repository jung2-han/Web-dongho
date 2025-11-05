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

// Get order status counts
$statusCounts = [];
$statuses = ['pending' => 'Chờ xác nhận', 'processing' => 'Đang xử lý', 
             'shipped' => 'Đang giao hàng', 'delivered' => 'Đã giao hàng', 
             'cancelled' => 'Đã hủy'];

foreach($statuses as $status => $label) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE status = ?");
    $stmt->execute([$status]);
    $statusCounts[$status] = $stmt->fetchColumn();
}
?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Quản lý đơn hàng</h1>
    </div>

    <!-- Status summary boxes -->
    <div class="status-boxes">
        <?php foreach($statuses as $status => $label): ?>
            <div class="status-box">
                <h3><?= $label ?></h3>
                <div class="count"><?= $statusCounts[$status] ?? 0 ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $o): ?>
                <tr>
                    <td>#<?= (int)$o['id'] ?></td>
                    <td>
                        <div><?= htmlspecialchars($o['username']) ?></div>
                        <div class="text-muted"><?= htmlspecialchars($o['email']) ?></div>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
                    <td>
                        <select onchange="updateStatus(<?= $o['id'] ?>, this.value)" class="status-select status-<?= $o['status'] ?>">
                            <?php foreach($statuses as $status => $label): ?>
                                <option value="<?= $status ?>" <?= $status === $o['status'] ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><?= number_format($o['total_amount']) ?> ₫</td>
                    <td>
                        <button onclick="openOrderDetails(<?= $o['id'] ?>)" class="btn-view">Chi tiết</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.status-boxes {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-bottom: 2rem;
}

.status-box {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}

.status-box h3 {
    margin: 0;
    font-size: 0.9rem;
    color: #666;
}

.status-box .count {
    font-size: 1.5rem;
    font-weight: bold;
    margin-top: 8px;
}

.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }

.text-muted { color: #6c757d; font-size: 0.9em; }

.status-select {
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.status-select.status-pending { background: #fff3cd; }
.status-select.status-confirmed { background: #cce5ff; }
.status-select.status-shipping { background: #d4edda; }
.status-select.status-completed { background: #e2e3e5; }
.status-select.status-cancelled { background: #f8d7da; }

.btn-view {
    padding: 4px 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
</style>

<script>
async function updateStatus(orderId, status) {
    if (!confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng này không?')) {
        // Reset select to previous value
        location.reload();
        return;
    }
    
    try {
        const response = await fetch('?r=admin/order/update-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${orderId}&status=${status}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            location.reload();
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

function openOrderDetails(orderId) {
    window.location.href = `?r=admin/order/view&id=${orderId}`;
}
</script>
