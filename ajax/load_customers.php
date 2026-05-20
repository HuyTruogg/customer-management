<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Customer.php';

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$search = $_GET['search'] ?? '';
$group_id = $_GET['group_id'] ?? '';
$page = (int)($_GET['page'] ?? 1);

$customerModel = new Customer($pdo);
$result = $customerModel->getAll($search, $group_id, $page, 5);

// Render HTML cho bảng
$html = '';
if (empty($result['data'])) {
    $html = '<tr><td colspan="8" class="text-center text-muted py-4">Không tìm thấy khách hàng nào</td></tr>';
} else {
    foreach ($result['data'] as $index => $c) {
        $stt = ($page - 1) * 5 + $index + 1;
        $groupBadge = $c['group_name'] 
            ? '<span class="badge bg-primary-subtle text-primary">' . htmlspecialchars($c['group_name']) . '</span>' 
            : '<span class="text-muted">—</span>';
        
        $html .= '<tr>';
        $html .= '<td>' . $stt . '</td>';
        $html .= '<td class="fw-semibold">' . htmlspecialchars($c['full_name']) . '</td>';
        $html .= '<td>' . htmlspecialchars($c['email']) . '</td>';
        $html .= '<td>' . htmlspecialchars($c['phone']) . '</td>';
        $html .= '<td>' . htmlspecialchars($c['address']) . '</td>';
        $html .= '<td>' . $groupBadge . '</td>';
        $html .= '<td>' . date('d/m/Y', strtotime($c['created_at'])) . '</td>';
        $html .= '<td class="text-center">';
        $html .= '<button class="btn btn-info btn-action btn-view-interactions" data-id="' . $c['id'] . '" data-name="' . htmlspecialchars($c['full_name']) . '" title="Xem tương tác"><i class="bi bi-chat-dots text-white"></i></button> ';
        $html .= '<a href="customer_form.php?id=' . $c['id'] . '" class="btn btn-warning btn-action" title="Sửa"><i class="bi bi-pencil"></i></a> ';
        $html .= '<button class="btn btn-danger btn-action btn-delete-customer" data-id="' . $c['id'] . '" data-name="' . htmlspecialchars($c['full_name']) . '" title="Xóa"><i class="bi bi-trash"></i></button>';
        $html .= '</td>';
        $html .= '</tr>';
    }
}

// Render phân trang
$pagination = '';
if ($result['pages'] > 1) {
    $pagination = '<nav><ul class="pagination pagination-sm justify-content-center mb-0">';
    for ($i = 1; $i <= $result['pages']; $i++) {
        $active = $i == $page ? 'active' : '';
        $pagination .= '<li class="page-item ' . $active . '"><a class="page-link ajax-page" href="#" data-page="' . $i . '">' . $i . '</a></li>';
    }
    $pagination .= '</ul></nav>';
}

echo json_encode([
    'html' => $html,
    'pagination' => $pagination,
    'total' => $result['total']
]);
