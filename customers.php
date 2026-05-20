<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Customer.php';
require_once 'classes/CustomerGroup.php';
requireLogin();

$customerModel = new Customer($pdo);
$groupModel = new CustomerGroup($pdo);
$groups = $groupModel->getAll();
$result = $customerModel->getAll('', '', 1, 5);

$pageTitle = 'Quản lý khách hàng';
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Khách hàng <span class="badge bg-primary" id="totalCount"><?= $result['total'] ?></span></h4>
    <a href="customer_form.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Thêm khách hàng
    </a>
</div>

<!-- Bộ lọc & Tìm kiếm -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchCustomer" class="form-control" placeholder="Tìm theo tên, email, SĐT...">
                </div>
            </div>
            <div class="col-md-4">
                <select id="filterGroup" class="form-select">
                    <option value="">-- Tất cả nhóm --</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= e($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Bảng khách hàng -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Họ tên</th>
                        <th width="15%">Email</th>
                        <th width="12%">Điện thoại</th>
                        <th width="13%">Địa chỉ</th>
                        <th width="10%">Nhóm</th>
                        <th width="12%">Ngày tạo</th>
                        <th width="13%" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    <?php foreach ($result['data'] as $index => $c): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($c['full_name']) ?></td>
                        <td><?= e($c['email']) ?></td>
                        <td><?= e($c['phone']) ?></td>
                        <td><?= e($c['address']) ?></td>
                        <td>
                            <?php if ($c['group_name']): ?>
                                <span class="badge bg-primary-subtle text-primary"><?= e($c['group_name']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td class="text-center">
                            <button class="btn btn-info btn-action btn-view-interactions" data-id="<?= $c['id'] ?>" data-name="<?= e($c['full_name']) ?>" title="Xem tương tác">
                                <i class="bi bi-chat-dots text-white"></i>
                            </button>
                            <a href="customer_form.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-action" title="Sửa">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-danger btn-action btn-delete-customer" data-id="<?= $c['id'] ?>" data-name="<?= e($c['full_name']) ?>" title="Xóa">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($result['data'])): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Không có khách hàng nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Phân trang -->
    <div class="card-footer bg-white" id="paginationArea">
        <?php if ($result['pages'] > 1): ?>
        <nav>
            <ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                <li class="page-item <?= $i == 1 ? 'active' : '' ?>">
                    <a class="page-link ajax-page" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Modal xem tương tác -->
<div class="modal fade" id="interactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="interactionModalLabel">Lịch sử tương tác</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="interactionModalBody">
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
