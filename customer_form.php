<?php
session_start();
require_once 'config/database.php';
require_once 'classes/Customer.php';
require_once 'classes/CustomerGroup.php';
requireLogin();

$customerModel = new Customer($pdo);
$groupModel = new CustomerGroup($pdo);
$groups = $groupModel->getAll();

$id = $_GET['id'] ?? null;
$customer = null;
$isEdit = false;

if ($id) {
    $customer = $customerModel->getById($id);
    if (!$customer) {
        flash('error', 'Không tìm thấy khách hàng!');
        redirect('customers.php');
    }
    $isEdit = true;
}

// Xử lý form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'group_id' => $_POST['group_id'] ?? '',
        'notes' => trim($_POST['notes'] ?? '')
    ];

    // Validate
    $errors = [];
    if (empty($data['full_name'])) {
        $errors[] = 'Họ tên không được để trống!';
    }
    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ!';
    }
    if ($data['phone'] && !preg_match('/^[0-9]{9,11}$/', $data['phone'])) {
        $errors[] = 'Số điện thoại không hợp lệ (9-11 số)!';
    }

    if (empty($errors)) {
        if ($isEdit) {
            $customerModel->update($id, $data);
            flash('success', 'Cập nhật khách hàng thành công!');
        } else {
            $customerModel->create($data);
            flash('success', 'Thêm khách hàng thành công!');
        }
        redirect('customers.php');
    }
}

$pageTitle = $isEdit ? 'Sửa khách hàng' : 'Thêm khách hàng';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'person-plus' ?> me-2"></i>
                    <?= $isEdit ? 'Sửa khách hàng' : 'Thêm khách hàng mới' ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control"
                                value="<?= e($data['full_name'] ?? $customer['full_name'] ?? '') ?>" required>
                            <div class="invalid-feedback">Vui lòng nhập họ tên</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= e($data['email'] ?? $customer['email'] ?? '') ?>">
                            <div class="invalid-feedback">Email không hợp lệ</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" pattern="[0-9]{9,11}"
                                value="<?= e($data['phone'] ?? $customer['phone'] ?? '') ?>">
                            <div class="invalid-feedback">SĐT gồm 9-11 chữ số</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nhóm khách hàng</label>
                            <select name="group_id" class="form-select">
                                <option value="">-- Chọn nhóm --</option>
                                <?php foreach ($groups as $g): ?>
                                    <option value="<?= $g['id'] ?>"
                                        <?= ($data['group_id'] ?? $customer['group_id'] ?? '') == $g['id'] ? 'selected' : '' ?>>
                                        <?= e($g['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Địa chỉ</label>
                            <input type="text" name="address" class="form-control"
                                value="<?= e($data['address'] ?? $customer['address'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Ghi chú</label>
                            <textarea name="notes" class="form-control" rows="3"><?= e($data['notes'] ?? $customer['notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Cập nhật' : 'Thêm mới' ?>
                        </button>
                        <a href="customers.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
