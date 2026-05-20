<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Customer.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID không hợp lệ']);
        exit;
    }

    $customerModel = new Customer($pdo);
    
    try {
        $customerModel->delete($id);
        $total = $customerModel->countAll();
        echo json_encode(['success' => true, 'total' => $total]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Không thể xóa: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
