<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$studentId = $_POST['student_id'] ?? null;
$amount = $_POST['amount'] ?? 0;

if (!$studentId || !$amount) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

try {
    execute("INSERT INTO payments (student_id, amount, payment_method, notes, received_by, created_at) VALUES (?, ?, ?, ?, ?, NOW())", 
            [$studentId, $amount, $_POST['payment_method'] ?? 'cash', $_POST['notes'] ?? null, $_SESSION['user_id'] ?? 1]);
    echo json_encode(['success' => true, 'message' => 'تم تسجيل الدفعة بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
