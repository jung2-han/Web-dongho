<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Guard access
$user_id = $_SESSION['user_id'] ?? ($_SESSION['user']['id'] ?? 0);
$stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$role = $stmt->fetchColumn();

if ($role !== 'admin') {
    header('Location: ?r=');
    exit;
}

// Get date ranges
$today = date('Y-m-d');
$sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
$fourteenDaysAgo = date('Y-m-d', strtotime('-14 days'));

// Get sales data for last 7 days
$stmt = $db->prepare("
    SELECT 
        DATE(o.order_date) as sale_date,
        COUNT(DISTINCT o.id) as num_orders,
        COUNT(oi.id) as num_products,
        SUM(o.total_amount) as revenue
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.status IN ('delivered', 'shipped')
    AND DATE(o.order_date) BETWEEN ? AND ?
    GROUP BY DATE(o.order_date)
    ORDER BY sale_date DESC
");

$stmt->execute([$sevenDaysAgo, $today]);
$currentPeriod = $stmt->fetchAll();

// Get previous 7 days data for comparison
$stmt->execute([$fourteenDaysAgo, $sevenDaysAgo]);
$previousPeriod = $stmt->fetchAll();

// Calculate totals
$currentTotal = array_reduce($currentPeriod, function($carry, $item) {
    $carry['revenue'] += $item['revenue'];
    $carry['orders'] += $item['num_orders'];
    $carry['products'] += $item['num_products'];
    return $carry;
}, ['revenue' => 0, 'orders' => 0, 'products' => 0]);

$previousTotal = array_reduce($previousPeriod, function($carry, $item) {
    $carry['revenue'] += $item['revenue'];
    $carry['orders'] += $item['num_orders'];
    $carry['products'] += $item['num_products'];
    return $carry;
}, ['revenue' => 0, 'orders' => 0, 'products' => 0]);

?>

<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Thống kê doanh số</h1>
        <div style="display:flex;gap:10px;align-items:center;">
            <div class="date-picker">
                <label>Từ ngày:</label>
                <input type="date" id="startDate" 
                       value="<?= $sevenDaysAgo ?>" 
                       max="<?= $today ?>"
                       onchange="updateStats()">
            </div>
            <div class="date-picker">
                <label>Đến ngày:</label>
                <input type="date" id="endDate" 
                       value="<?= $today ?>" 
                       max="<?= $today ?>"
                       onchange="updateStats()">
            </div>
            <select id="presetRange" onchange="updateDateRange(this.value)">
                <option value="7">7 ngày qua</option>
                <option value="30">30 ngày qua</option>
                <option value="90">90 ngày qua</option>
                <option value="custom">Tùy chỉnh</option>
            </select>
            <button class="btn" id="exportBtn" style="padding:8px 12px;background:#2e7d32;color:#fff;border-radius:6px;border:none;cursor:pointer;">Xuất dữ liệu</button>
        </div>
    </div>

    <!-- Summary boxes -->
    <div class="summary-boxes">
        <div class="summary-box">
            <h3>Doanh thu</h3>
            <div class="amount"><?= number_format($currentTotal['revenue']) ?> đ</div>
            <div class="comparison <?= $currentTotal['revenue'] >= $previousTotal['revenue'] ? 'up' : 'down' ?>">
                <?php 
                $revDiff = $currentTotal['revenue'] - $previousTotal['revenue'];
                $revPct = $previousTotal['revenue'] ? round(($revDiff / $previousTotal['revenue']) * 100, 1) : 0;
                echo $revPct >= 0 ? '+' . $revPct : $revPct;
                ?>%
            </div>
        </div>
        <div class="summary-box">
            <h3>Đơn hàng</h3>
            <div class="amount"><?= $currentTotal['orders'] ?></div>
            <div class="comparison <?= $currentTotal['orders'] >= $previousTotal['orders'] ? 'up' : 'down' ?>">
                <?php 
                $orderDiff = $currentTotal['orders'] - $previousTotal['orders'];
                $orderPct = $previousTotal['orders'] ? round(($orderDiff / $previousTotal['orders']) * 100, 1) : 0;
                echo $orderPct >= 0 ? '+' . $orderPct : $orderPct;
                ?>%
            </div>
        </div>
        <div class="summary-box">
            <h3>Sản phẩm bán ra</h3>
            <div class="amount"><?= $currentTotal['products'] ?></div>
            <div class="comparison <?= $currentTotal['products'] >= $previousTotal['products'] ? 'up' : 'down' ?>">
                <?php 
                $prodDiff = $currentTotal['products'] - $previousTotal['products'];
                $prodPct = $previousTotal['products'] ? round(($prodDiff / $previousTotal['products']) * 100, 1) : 0;
                echo $prodPct >= 0 ? '+' . $prodPct : $prodPct;
                ?>%
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-container">
        <canvas id="salesChart"></canvas>
    </div>

    <!-- Detailed table -->
    <div class="table-responsive" style="margin-top: 2rem;">
        <h2>Chi tiết doanh số 7 ngày qua</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Số đơn hàng</th>
                    <th>Sản phẩm bán ra</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($currentPeriod as $day): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($day['sale_date'])) ?></td>
                    <td><?= $day['num_orders'] ?></td>
                    <td><?= $day['num_products'] ?></td>
                    <td><?= number_format($day['revenue']) ?> đ</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.summary-boxes {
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

.comparison {
    font-size: 0.9rem;
    padding: 4px 8px;
    border-radius: 4px;
    display: inline-block;
}

.comparison.up {
    background: #e6f4ea;
    color: #137333;
}

.comparison.down {
    background: #fce8e6;
    color: #c5221f;
}

.chart-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 2rem;
}

.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
.table th { background: #f8f9fa; }

.date-range {
    background: #f8f9fa;
    padding: 8px 16px;
    border-radius: 4px;
    font-weight: bold;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Prepare data for chart
const dates = <?= json_encode(array_column(array_reverse($currentPeriod), 'sale_date')) ?>;
const revenue = <?= json_encode(array_column(array_reverse($currentPeriod), 'revenue')) ?>;
const products = <?= json_encode(array_column(array_reverse($currentPeriod), 'num_products')) ?>;

// Add date range functions
function updateDateRange(days) {
    if (days === 'custom') {
        return; // Không thay đổi ngày nếu chọn tùy chỉnh
    }
    const end = new Date();
    const start = new Date();
    start.setDate(end.getDate() - days);
    
    document.getElementById('startDate').value = start.toISOString().split('T')[0];
    document.getElementById('endDate').value = end.toISOString().split('T')[0];
    updateStats();
}

async function updateStats() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    if (!startDate || !endDate || startDate > endDate) {
        window.createToast('error', 'Vui lòng chọn khoảng thời gian hợp lệ');
        return;
    }
    
    window.location.href = `?r=admin/stats&start=${startDate}&end=${endDate}`;
}

// Create chart
let salesChart;
const ctx = document.getElementById('salesChart').getContext('2d');
salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: dates.map(d => {
            const date = new Date(d);
            return date.toLocaleDateString('vi-VN');
        }),
        datasets: [{
            label: 'Doanh thu (đ)',
            data: revenue,
            borderColor: '#1e88e5',
            backgroundColor: '#1e88e5',
            yAxisID: 'y',
        }, {
            label: 'Sản phẩm bán ra',
            data: products,
            borderColor: '#43a047',
            backgroundColor: '#43a047',
            yAxisID: 'y1',
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Doanh thu (đ)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Số sản phẩm'
                },
                grid: {
                    drawOnChartArea: false
                }
            }
        }
    }
});
</script>
<script>
document.getElementById('exportBtn').addEventListener('click', function(){
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    if (!start || !end || start > end) { window.createToast('error','Vui lòng chọn khoảng thời gian hợp lệ'); return; }
    // Trigger download
    window.location.href = `?r=admin/stats/export&start=${start}&end=${end}`;
});
</script>