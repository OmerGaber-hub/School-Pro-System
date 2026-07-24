<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$accountId = $_POST['account_id'] ?? null;
$type = $_POST['transaction_type'] ?? 'deposit';
$amount = $_POST['amount'] ?? 0;

if (!$accountId || !$amount) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

try {
    // إضافة المعاملة
    execute("INSERT INTO bank_transactions (account_id, transaction_type, amount, description, transaction_date, created_at) VALUES (?, ?, ?, ?, CURDATE(), NOW())", 
            [$accountId, $type, $amount, $_POST['description'] ?? '']);
    
    // تحديث الرصيد
    if ($type == 'deposit') {
        execute("UPDATE bank_accounts SET current_balance = current_balance + ? WHERE id = ?", [$amount, $accountId]);
    } else {
        execute("UPDATE bank_accounts SET current_balance = current_balance - ? WHERE id = ?", [$amount, $accountId]);
    }
    
    echo json_encode(['success' => true, 'message' => 'تم تسجيل المعاملة بنجاح']);
} catch (Exception $e) { 
    echo json_encode(['success' => false, 'message' => $e->getMessage()]); 
}
