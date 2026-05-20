<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Interaction.php';
require_once 'classes/Customer.php';
requireLogin();

$interactionModel = new Interaction($pdo);
$customerModel = new Customer($pdo);

// Xử lý thêm tương tác
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'customer_id' => $_POST['customer_id'] ?? '',
        'user_id' => $_SESSION['user_id'],
        'type' => $_POST['type'] ?? 'other',
        'content' => trim($_POST['content'] ?? ''),
        'interaction_date' => $_POST['interaction_date'] ?? date('Y-m-d H:i:s')
    ];

    if (empty($data['customer_id']) || empty($data['content'])) {
        flash('error', 'Vui lòng điền đầy đủ thông tin!');
    } else {
        $interactionModel->create($data);
        flash('success', 'Thêm tương tác thành công!');
    }
    redirect('interactions.php');
}

$page = $_GET['page'] ?? 1;
$result = $interactionModel->getAll($page, 10);

// Lấy danh sách khách hàng cho dropdown
$allCustomers = $customerModel->getAll('', '', 1, 1000);

$typeLabels = ['call' => 'Gọi điện', 'email' => 'Email', 'meeting' => 'Gặp mặt', 'other' => 'Khác'];
$typeIcons = ['call' => 'bi-telephone', 'email' => 'bi-envelope', 'meeting' => 'bi-calendar-event', 'other' => 'bi-chat'];
$typeBadges = ['call' => 'bg-success', 'email' => 'bg-primary', 'meeting' => 'bg-warning text-dark', 'other' => 'bg-secondary'];

$pageTitle = 'Lịch sử tương tác';
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-chat-dots me-2"></i>Lịch sử tương tác</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInteractionModal">
        <i class="bi bi-plus-lg me-1"></i>Thêm tương tác
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="18%">Khách hàng</th>
                        <th width="10%">Loại</th>
                        <th width="32%">Nội dung</th>
                        <th width="12%">Người thực hiện</th>
                        <th width="12%">Ngày</th>
                        <th width="8%" class="text-center">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result['data'] as $index => $i): ?>
                    <tr>
                        <td><?= ($result['current_page'] - 1) * 10 + $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($i['customer_name']) ?></td>
                        <td>
                            <span class="badge <?= $typeBadges[$i['type']] ?? 'bg-secondary' ?>">
                                <i class="bi <?= $typeIcons[$i['type']] ?? 'bi-chat' ?> me-1"></i><?= $typeLabels[$i['type']] ?? 'Khác' ?>
                            </span>
                        </td>
                        <td><?= e($i['content']) ?></td>
                        <td><?= e($i['user_name'] ?? '—') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($i['interaction_date'])) ?></td>
                        <td class="text-center">
                            <button class="btn btn-danger btn-action btn-delete-interaction" data-id="<?= $i['id'] ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($result['data'])): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có tương tác nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($result['pages'] > 1): ?>
    <div class="card-footer bg-white">
        <nav>
            <ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($p = 1; $p <= $result['pages']; $p++): ?>
                <li class="page-item <?= $p == $result['current_page'] ? 'active' : '' ?>">
                    <a class="page-link" href="interactions.php?page=<?= $p ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- Modal thêm tương tác -->
<div class="modal fade" id="addInteractionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" class="needs-validation" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i>Thêm tương tác mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Khách hàng <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Chọn khách hàng --</option>
                            <?php foreach ($allCustomers['data'] as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['full_name']) ?> - <?= e($c['phone']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Vui lòng chọn khách hàng</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Loại tương tác</label>
                        <select name="type" class="form-select">
                            <option value="call">Gọi điện</option>
                            <option value="email">Email</option>
                            <option value="meeting">Gặp mặt</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ngày giờ</label>
                        <input type="datetime-local" name="interaction_date" class="form-control" value="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội dung <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="4" required placeholder="Mô tả nội dung tương tác..."></textarea>
                        <div class="invalid-feedback">Vui lòng nhập nội dung</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
