<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$type = $_POST['type'] ?? '';
$personId = $_POST['person_id'] ?? null;
$amount = $_POST['amount'] ?? 0;
$notes = $_POST['notes'] ?? '';

if (!$personId || !$amount) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

try {
    if ($type == 'employee') {
        execute("INSERT INTO salary_payments (employee_id, amount, payment_date, notes, created_at) VALUES (?, ?, CURDATE(), ?, NOW())", 
                [$personId, $amount, $notes]);
    } else {
        execute("INSERT INTO salary_payments (teacher_id, amount, payment_date, notes, created_at) VALUES (?, ?, CURDATE(), ?, NOW())", 
                [$personId, $amount, $notes]);
    }
    echo json_encode(['success' => true, 'message' => 'تم صرف الراتب بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
