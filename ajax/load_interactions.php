<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Interaction.php';

if (!isLoggedIn()) {
    echo json_encode(['html' => '<p class="text-danger">Unauthorized</p>']);
    exit;
}

$customerId = $_GET['customer_id'] ?? null;

if (!$customerId) {
    echo json_encode(['html' => '<p class="text-danger">ID không hợp lệ</p>']);
    exit;
}

$interactionModel = new Interaction($pdo);
$interactions = $interactionModel->getByCustomer($customerId);

$typeLabels = ['call' => 'Gọi điện', 'email' => 'Email', 'meeting' => 'Gặp mặt', 'other' => 'Khác'];
$typeIcons = ['call' => 'bi-telephone', 'email' => 'bi-envelope', 'meeting' => 'bi-calendar-event', 'other' => 'bi-chat'];
$typeBadges = ['call' => 'bg-success', 'email' => 'bg-primary', 'meeting' => 'bg-warning text-dark', 'other' => 'bg-secondary'];

$html = '';

if (empty($interactions)) {
    $html = '<div class="text-center text-muted py-4"><i class="bi bi-chat-dots" style="font-size:2rem"></i><p class="mt-2">Chưa có tương tác nào</p></div>';
} else {
    $html .= '<div class="table-responsive"><table class="table table-sm table-hover">';
    $html .= '<thead class="table-light"><tr><th>Loại</th><th>Nội dung</th><th>Người thực hiện</th><th>Ngày</th></tr></thead><tbody>';
    
    foreach ($interactions as $i) {
        $badge = '<span class="badge ' . ($typeBadges[$i['type']] ?? 'bg-secondary') . '">';
        $badge .= '<i class="bi ' . ($typeIcons[$i['type']] ?? 'bi-chat') . ' me-1"></i>';
        $badge .= ($typeLabels[$i['type']] ?? 'Khác') . '</span>';
        
        $html .= '<tr>';
        $html .= '<td>' . $badge . '</td>';
        $html .= '<td>' . htmlspecialchars($i['content']) . '</td>';
        $html .= '<td>' . htmlspecialchars($i['user_name'] ?? '—') . '</td>';
        $html .= '<td class="text-nowrap">' . date('d/m/Y H:i', strtotime($i['interaction_date'])) . '</td>';
        $html .= '</tr>';
    }
    
    $html .= '</tbody></table></div>';
    $html .= '<p class="text-muted small mt-2">Tổng: ' . count($interactions) . ' tương tác</p>';
}

echo json_encode(['html' => $html]);
