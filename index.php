<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Customer.php';
require_once 'classes/CustomerGroup.php';
require_once 'classes/Interaction.php';
requireLogin();

$customerModel = new Customer($pdo);
$groupModel = new CustomerGroup($pdo);
$interactionModel = new Interaction($pdo);

$totalCustomers = $customerModel->countAll();
$groups = $groupModel->getAll();
$totalGroups = count($groups);
$totalInteractions = $interactionModel->countAll();
$recentCustomers = $customerModel->getRecent(5);
$recentInteractions = $interactionModel->getRecent(5);

$vipCount = 0;
foreach ($groups as $g) {
    if (strcasecmp($g['name'], 'VIP') === 0) {
        $vipCount = $customerModel->countByGroup($g['id']);
        break;
    }
}

// Dữ liệu cho biểu đồ
$groupStats = $groupModel->getStatsForChart();
$dailyStats = $interactionModel->getStatsLast7Days();

$typeLabels = ['call' => 'Gọi điện', 'email' => 'Email', 'meeting' => 'Gặp mặt', 'other' => 'Khác'];
$typeIcons = ['call' => 'bi-telephone', 'email' => 'bi-envelope', 'meeting' => 'bi-calendar-event', 'other' => 'bi-chat'];

$pageTitle = 'Trang chủ';
include 'includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-speedometer2 me-2"></i>Trang chủ</h4>

<!-- Thẻ thống kê -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-primary p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase">Tổng khách hàng</div>
                    <div class="fs-3 fw-bold text-primary"><?= $totalCustomers ?></div>
                </div>
                <i class="bi bi-people stat-icon text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-success p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase">Nhóm khách hàng</div>
                    <div class="fs-3 fw-bold text-success"><?= $totalGroups ?></div>
                </div>
                <i class="bi bi-collection stat-icon text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-warning p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase">Lượt tương tác</div>
                    <div class="fs-3 fw-bold text-warning"><?= $totalInteractions ?></div>
                </div>
                <i class="bi bi-chat-dots stat-icon text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-info p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase">Khách VIP</div>
                    <div class="fs-3 fw-bold text-info"><?= $vipCount ?></div>
                </div>
                <i class="bi bi-star stat-icon text-info"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Khách hàng mới -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus me-1"></i>Khách hàng mới nhất</h6>
                <a href="customers.php" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Họ tên</th>
                                <th>Điện thoại</th>
                                <th>Nhóm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentCustomers as $c): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($c['full_name']) ?></td>
                                <td><?= e($c['phone']) ?></td>
                                <td>
                                    <?php if ($c['group_name']): ?>
                                        <span class="badge bg-primary-subtle text-primary"><?= e($c['group_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentCustomers)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Chưa có khách hàng</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tương tác gần đây -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-1"></i>Tương tác gần đây</h6>
                <a href="interactions.php" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentInteractions as $i): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <i class="bi <?= $typeIcons[$i['type']] ?? 'bi-chat' ?> interaction-type-<?= $i['type'] ?> me-1"></i>
                                <strong><?= e($i['customer_name']) ?></strong>
                                <span class="badge bg-secondary-subtle text-secondary ms-1"><?= $typeLabels[$i['type']] ?? 'Khác' ?></span>
                                <div class="text-muted small mt-1"><?= e(mb_substr($i['content'], 0, 80)) ?>...</div>
                            </div>
                            <small class="text-muted text-nowrap ms-2"><?= date('d/m/Y', strtotime($i['interaction_date'])) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($recentInteractions)): ?>
                    <div class="list-group-item text-center text-muted py-3">Chưa có tương tác</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Biểu đồ thống kê -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-1"></i>Khách hàng theo nhóm</h6>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 180px;">
                    <canvas id="groupChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart me-1"></i>Tương tác 7 ngày qua</h6>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 180px;">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Biểu đồ tròn: Khách hàng theo nhóm
    new Chart(document.getElementById('groupChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode(array_column($groupStats, 'name')) ?>,
            datasets: [{
                data: <?= json_encode(array_map('intval', array_column($groupStats, 'total'))) ?>,
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#6610f2', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Biểu đồ cột: Tương tác 7 ngày qua
    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($dailyStats, 'label')) ?>,
            datasets: [{
                label: 'Số tương tác',
                data: <?= json_encode(array_column($dailyStats, 'total')) ?>,
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
