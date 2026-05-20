<?php
session_start();
require_once 'config/database.php';
require_once 'classes/CustomerGroup.php';
requireLogin();

$groupModel = new CustomerGroup($pdo);

// Xử lý form thêm/sửa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? '')
    ];

    if (empty($data['name'])) {
        flash('error', 'Tên nhóm không được để trống!');
    } else {
        if ($action === 'edit' && !empty($_POST['id'])) {
            $groupModel->update($_POST['id'], $data);
            flash('success', 'Cập nhật nhóm thành công!');
        } else {
            $groupModel->create($data);
            flash('success', 'Thêm nhóm thành công!');
        }
    }
    redirect('groups.php');
}

$groups = $groupModel->getAll();

// Lấy thông tin nhóm đang sửa
$editGroup = null;
if (isset($_GET['edit'])) {
    $editGroup = $groupModel->getById($_GET['edit']);
}

$pageTitle = 'Quản lý nhóm khách hàng';
include 'includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-collection me-2"></i>Nhóm khách hàng</h4>

<div class="row g-4">
    <!-- Form thêm/sửa -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-<?= $editGroup ? 'pencil' : 'plus-circle' ?> me-1"></i>
                    <?= $editGroup ? 'Sửa nhóm' : 'Thêm nhóm mới' ?>
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="<?= $editGroup ? 'edit' : 'add' ?>">
                    <?php if ($editGroup): ?>
                        <input type="hidden" name="id" value="<?= $editGroup['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên nhóm <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            value="<?= e($editGroup['name'] ?? '') ?>">
                        <div class="invalid-feedback">Vui lòng nhập tên nhóm</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($editGroup['description'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i><?= $editGroup ? 'Cập nhật' : 'Thêm' ?>
                        </button>
                        <?php if ($editGroup): ?>
                            <a href="groups.php" class="btn btn-outline-secondary">Hủy</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Danh sách nhóm -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Tên nhóm</th>
                                <th width="35%">Mô tả</th>
                                <th width="15%">Số KH</th>
                                <th width="20%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($groups as $index => $g): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= e($g['name']) ?></td>
                                <td class="text-muted"><?= e($g['description']) ?></td>
                                <td><span class="badge bg-secondary"><?= $g['customer_count'] ?></span></td>
                                <td class="text-center">
                                    <a href="groups.php?edit=<?= $g['id'] ?>" class="btn btn-warning btn-action" title="Sửa">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-danger btn-action btn-delete-group" data-id="<?= $g['id'] ?>" data-name="<?= e($g['name']) ?>" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($groups)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Chưa có nhóm nào</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
