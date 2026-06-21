<?php
require_once 'includes/admin_auth.php';
requireAdmin();
$adminTitle = 'Dashboard';

$totalProducts   = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalOrders     = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$totalUsers      = $conn->query("SELECT COUNT(DISTINCT customer_email) as c FROM orders")->fetch_assoc()['c'];
$totalRevenue    = $conn->query("SELECT SUM(total_price) as t FROM orders")->fetch_assoc()['t'] ?? 0;
$lowStockCount   = $conn->query("SELECT COUNT(*) as c FROM products WHERE stock > 0 AND stock <= 5")->fetch_assoc()['c'];
$outOfStockCount = $conn->query("SELECT COUNT(*) as c FROM products WHERE stock = 0")->fetch_assoc()['c'];

$recentOrders   = $conn->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 8");
$recentProducts = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");

// ── Chart: last 7 days ──────────────────────────────────────────────────────
$weekRows = $conn->query("
    SELECT DATE(created_at) as d,
           COALESCE(SUM(total_price),0) as revenue,
           COUNT(*) as orders
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
      AND status != 'cancelled'
    GROUP BY DATE(created_at)
");
$weekMap = [];
while ($r = $weekRows->fetch_assoc()) $weekMap[$r['d']] = $r;

$chartWeek = ['labels' => [], 'revenue' => [], 'orders' => []];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chartWeek['labels'][]  = date('D d/m', strtotime($date));
    $chartWeek['revenue'][] = isset($weekMap[$date]) ? round((float)$weekMap[$date]['revenue'], 2) : 0;
    $chartWeek['orders'][]  = isset($weekMap[$date]) ? (int)$weekMap[$date]['orders'] : 0;
}

// ── Chart: last 12 months ───────────────────────────────────────────────────
$monthRows = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as m,
           COALESCE(SUM(total_price),0) as revenue,
           COUNT(*) as orders
    FROM orders
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
      AND status != 'cancelled'
    GROUP BY m ORDER BY m ASC
");
$monthMap = [];
while ($r = $monthRows->fetch_assoc()) $monthMap[$r['m']] = $r;

$chartMonth = ['labels' => [], 'revenue' => [], 'orders' => []];
for ($i = 11; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("-$i months"));
    $chartMonth['labels'][]  = date('M Y', strtotime($m . '-01'));
    $chartMonth['revenue'][] = isset($monthMap[$m]) ? round((float)$monthMap[$m]['revenue'], 2) : 0;
    $chartMonth['orders'][]  = isset($monthMap[$m]) ? (int)$monthMap[$m]['orders'] : 0;
}

// ── Chart: by year ──────────────────────────────────────────────────────────
$yearRows = $conn->query("
    SELECT YEAR(created_at) as y,
           COALESCE(SUM(total_price),0) as revenue,
           COUNT(*) as orders
    FROM orders
    WHERE status != 'cancelled'
    GROUP BY y ORDER BY y ASC
");
$chartYear = ['labels' => [], 'revenue' => [], 'orders' => []];
while ($r = $yearRows->fetch_assoc()) {
    $chartYear['labels'][]  = (string)$r['y'];
    $chartYear['revenue'][] = round((float)$r['revenue'], 2);
    $chartYear['orders'][]  = (int)$r['orders'];
}
if (empty($chartYear['labels'])) {
    $chartYear = ['labels' => [date('Y')], 'revenue' => [0], 'orders' => [0]];
}

// ── Best seller & total units sold ──────────────────────────────────────────
$bestSeller = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o   ON oi.order_id   = o.id
    WHERE o.status != 'cancelled'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 1
")->fetch_assoc();

$totalSold = $conn->query("
    SELECT COALESCE(SUM(oi.quantity),0) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
")->fetch_assoc()['total'];

include 'includes/admin_layout.php';
?>

<!-- Stat Cards -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon red">
            <i class="fa-solid fa-dollar-sign"></i>
        </div>
        <div>
            <div class="stat-num">DH <?= number_format($totalRevenue, 0) ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon dark">
            <i class="fa-solid fa-box-open"></i>
        </div>
        <div>
            <div class="stat-num"><?= $totalOrders ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-shoe-prints"></i>
        </div>
        <div>
            <div class="stat-num"><?= $totalProducts ?></div>
            <div class="stat-label">Products</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="stat-num"><?= $totalUsers ?></div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <div class="stat-num"><?= $lowStockCount ?></div>
            <div class="stat-label">Low Stock Alerts</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon dark">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div>
            <div class="stat-num"><?= $outOfStockCount ?></div>
            <div class="stat-label">Out of Stock</div>
        </div>
    </div>
</div>

<!-- Stock alert banner on dashboard -->
<?php if ($outOfStockCount > 0 || $lowStockCount > 0): ?>
<div style="background:#fff8f0;border:1px solid #f59e0b;border-left:5px solid #f59e0b;border-radius:8px;padding:16px 20px;margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
        <i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;font-size:20px;"></i>
        <span style="font-weight:700;font-size:15px;color:#92400e;">Stock Alert</span>
    </div>
    <?php if ($outOfStockCount > 0): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px solid #fde68a;">
        <div style="font-size:14px;color:#7f1d1d;">
            <i class="fa-solid fa-circle-xmark" style="color:#ef4444;margin-right:6px;"></i>
            <strong><?= $outOfStockCount ?></strong> product(s) are <strong>out of stock</strong> and hidden from the public store.
        </div>
        <a href="products.php?filter=out_of_stock" style="background:#ef4444;color:#fff;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;flex-shrink:0;">
            <i class="fa-solid fa-arrow-right" style="margin-right:4px;"></i> View
        </a>
    </div>
    <?php endif; ?>
    <?php if ($lowStockCount > 0): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:8px 0;border-top:1px solid #fde68a;">
        <div style="font-size:14px;color:#78350f;">
            <i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b;margin-right:6px;"></i>
            <strong><?= $lowStockCount ?></strong> product(s) have <strong>low stock</strong> (5 units or fewer).
        </div>
        <a href="products.php?filter=low_stock" style="background:#f59e0b;color:#fff;padding:6px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;flex-shrink:0;">
            <i class="fa-solid fa-arrow-right" style="margin-right:4px;"></i> View
        </a>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ═══ Sales Statistics Chart ═══════════════════════════════════════════ -->
<div class="admin-card" style="margin-bottom:24px;">

    <!-- Card header with period buttons -->
    <div class="admin-card-header">
        <span class="admin-card-title">Sales Statistics</span>
        <div style="display:flex;gap:6px;">
            <button id="btn-week"  onclick="switchChart('week')"
                style="padding:6px 16px;border-radius:var(--radius);font-size:13px;font-weight:700;cursor:pointer;border:2px solid var(--primary);background:var(--primary);color:#fff;transition:all .2s;">
                Week
            </button>
            <button id="btn-month" onclick="switchChart('month')"
                style="padding:6px 16px;border-radius:var(--radius);font-size:13px;font-weight:700;cursor:pointer;border:2px solid var(--border);background:transparent;color:var(--dark);transition:all .2s;">
                Month
            </button>
            <button id="btn-year"  onclick="switchChart('year')"
                style="padding:6px 16px;border-radius:var(--radius);font-size:13px;font-weight:700;cursor:pointer;border:2px solid var(--border);background:transparent;color:var(--dark);transition:all .2s;">
                Year
            </button>
        </div>
    </div>

    <!-- Quick stats strip -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);border-bottom:1px solid var(--border);">
        <div style="padding:18px 24px;border-right:1px solid var(--border);">
            <div style="font-size:11px;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;">Period Revenue</div>
            <div id="stat-revenue" style="font-family:var(--font-head);font-size:22px;font-weight:900;color:var(--primary);">DH 0.00</div>
        </div>
        <div style="padding:18px 24px;border-right:1px solid var(--border);">
            <div style="font-size:11px;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;">Orders</div>
            <div id="stat-orders" style="font-family:var(--font-head);font-size:22px;font-weight:900;">0</div>
        </div>
        <div style="padding:18px 24px;border-right:1px solid var(--border);">
            <div style="font-size:11px;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;">Products Sold</div>
            <div style="font-family:var(--font-head);font-size:22px;font-weight:900;"><?= number_format($totalSold) ?></div>
        </div>
        <div style="padding:18px 24px;">
            <div style="font-size:11px;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px;">Best Seller</div>
            <div style="font-family:var(--font-head);font-size:15px;font-weight:900;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"
                 title="<?= htmlspecialchars($bestSeller['name'] ?? '') ?>">
                <?= htmlspecialchars($bestSeller['name'] ?? '—') ?>
            </div>
            <?php if ($bestSeller): ?>
            <div style="font-size:12px;color:var(--mid);margin-top:2px;"><?= number_format($bestSeller['total_sold']) ?> units sold</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Chart canvas -->
    <div style="padding:24px 24px 16px;position:relative;height:280px;">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<!-- Two-column layout -->
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">

    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Recent Orders</span>
            <a href="orders.php" class="btn-admin-primary" style="font-size:12px;padding:7px 16px;">
                <i class="fa-solid fa-list" style="font-size:11px;"></i> View All
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentOrders->num_rows === 0): ?>
                    <tr><td colspan="6" style="text-align:center;color:var(--mid);padding:32px;">No orders yet.</td></tr>
                    <?php else: ?>
                    <?php while($o = $recentOrders->fetch_assoc()): ?>
                    <tr>
                        <td style="font-family:var(--font-head);font-weight:700;">#<?= $o['id'] ?></td>
                        <td>
                            <div style="font-weight:600;"><?= htmlspecialchars($o['customer_name']) ?></div>
                            <div style="font-size:12px;color:var(--mid);"><?= htmlspecialchars($o['customer_email']) ?></div>
                        </td>
                        <td style="font-family:var(--font-head);font-size:16px;font-weight:700;color:var(--primary);">DH <?= number_format($o['total_price'], 2) ?></td>
                        <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                        <td style="font-size:12px;color:var(--mid);"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                        <td>
                            <a href="order-detail.php?id=<?= $o['id'] ?>" class="btn-sm btn-sm-view">
                                <i class="fa-regular fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions + Recent Products -->
    <div>
        <div class="admin-card" style="margin-bottom:24px;">
            <div class="admin-card-header"><span class="admin-card-title">Quick Actions</span></div>
            <div class="admin-card-body" style="display:flex;flex-direction:column;gap:10px;">
                <a href="add-product.php" class="btn-admin-primary" style="justify-content:center;">
                    <i class="fa-solid fa-plus"></i> Add New Product
                </a>
                <a href="products.php" class="btn-admin-primary" style="background:var(--dark);justify-content:center;">
                    <i class="fa-solid fa-shoe-prints"></i> Manage Products
                </a>
                <a href="orders.php" class="btn-admin-primary" style="background:var(--dark);justify-content:center;">
                    <i class="fa-solid fa-box-open"></i> View All Orders
                </a>
                <a href="<?= SITE_URL ?>" target="_blank" class="btn-admin-primary" style="background:var(--off-white);color:var(--dark);justify-content:center;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Store
                </a>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Latest Products</span></div>
            <div style="padding:0 16px;">
                <?php while($p = $recentProducts->fetch_assoc()): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--off-white);">
                    <img src="<?= htmlspecialchars(getPrimaryImage($p['image'])) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($p['name']) ?></div>
                        <div style="font-size:12px;color:var(--primary);font-weight:700;">DH <?= number_format($p['price'],2) ?></div>
                    </div>
                    <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn-sm btn-sm-edit" style="flex-shrink:0;">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const chartData = {
    week:  <?= json_encode($chartWeek)  ?>,
    month: <?= json_encode($chartMonth) ?>,
    year:  <?= json_encode($chartYear)  ?>
};

const salesChart = new Chart(document.getElementById('salesChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: chartData.week.labels,
        datasets: [
            {
                label: 'Revenue (DH)',
                data: chartData.week.revenue,
                backgroundColor: 'rgba(220,38,38,0.85)',
                borderColor:     'rgba(220,38,38,1)',
                borderWidth: 0,
                borderRadius: 6,
                borderSkipped: false,
                yAxisID: 'yRev',
                order: 2
            },
            {
                label: 'Orders',
                data: chartData.week.orders,
                type: 'line',
                borderColor:       'rgba(59,130,246,1)',
                backgroundColor:   'rgba(59,130,246,0.07)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor:  'rgba(59,130,246,1)',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true,
                yAxisID: 'yOrd',
                order: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                position: 'top',
                labels: { usePointStyle: true, padding: 20, font: { size: 13 } }
            },
            tooltip: {
                padding: 12,
                callbacks: {
                    label: ctx => ctx.datasetIndex === 0
                        ? ' Revenue: DH ' + ctx.parsed.y.toFixed(2)
                        : ' Orders: '    + ctx.parsed.y
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 12 } }
            },
            yRev: {
                type: 'linear',
                position: 'left',
                grid: { color: 'rgba(0,0,0,0.05)' },
                ticks: {
                    callback: v => 'DH ' + v.toLocaleString(),
                    font: { size: 12 }
                }
            },
            yOrd: {
                type: 'linear',
                position: 'right',
                grid: { drawOnChartArea: false },
                ticks: { stepSize: 1, precision: 0, font: { size: 12 } }
            }
        }
    }
});

function updateStats(period) {
    const d   = chartData[period];
    const rev = d.revenue.reduce((a, b) => a + b, 0);
    const ord = d.orders.reduce((a, b) => a + b, 0);
    document.getElementById('stat-revenue').textContent =
        'DH ' + rev.toLocaleString('en', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('stat-orders').textContent = ord;
}

function switchChart(period) {
    const d = chartData[period];
    salesChart.data.labels              = d.labels;
    salesChart.data.datasets[0].data   = d.revenue;
    salesChart.data.datasets[1].data   = d.orders;
    salesChart.update('none');
    updateStats(period);

    ['week','month','year'].forEach(p => {
        const btn = document.getElementById('btn-' + p);
        const on  = p === period;
        btn.style.background  = on ? 'var(--primary)' : 'transparent';
        btn.style.color       = on ? '#fff'           : 'var(--dark)';
        btn.style.borderColor = on ? 'var(--primary)' : 'var(--border)';
    });
}

// Auto-select the first period that has actual data
const defaultPeriod = ['week','month','year'].find(p =>
    chartData[p].revenue.some(v => v > 0) || chartData[p].orders.some(v => v > 0)
) || 'year';
switchChart(defaultPeriod);

// ── Dark-mode chart theming ──────────────────────────────────
function applyChartTheme() {
    const dark      = document.documentElement.classList.contains('dark-mode');
    const tickColor = dark ? '#888888' : '#666666';
    const gridColor = dark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const legendColor = dark ? '#cccccc' : '#444444';

    // Tick & grid colours
    salesChart.options.scales.x.ticks.color        = tickColor;
    salesChart.options.scales.x.grid.color         = gridColor;
    salesChart.options.scales.yRev.ticks.color     = tickColor;
    salesChart.options.scales.yRev.grid.color      = gridColor;
    salesChart.options.scales.yOrd.ticks.color     = tickColor;

    // Legend label colour
    salesChart.options.plugins.legend.labels.color = legendColor;

    // Tooltip colours
    salesChart.options.plugins.tooltip.backgroundColor = dark ? '#1e1e1e' : '#ffffff';
    salesChart.options.plugins.tooltip.titleColor      = dark ? '#f0f0f0' : '#111111';
    salesChart.options.plugins.tooltip.bodyColor       = dark ? '#cccccc' : '#444444';
    salesChart.options.plugins.tooltip.borderColor     = dark ? '#333333' : 'rgba(0,0,0,0.08)';
    salesChart.options.plugins.tooltip.borderWidth     = 1;

    salesChart.update('none');
}

applyChartTheme();

// Re-apply whenever the toggle button is clicked
const _themeBtn = document.getElementById('themeToggleBtn');
if (_themeBtn) {
    _themeBtn.addEventListener('click', () => setTimeout(applyChartTheme, 50));
}
</script>

<?php include 'includes/admin_layout_end.php'; ?>
