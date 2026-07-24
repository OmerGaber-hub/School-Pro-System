<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO bank_accounts (bank_name, account_number, account_type, current_balance, status, created_at) VALUES (?, ?, ?, ?, 'active', NOW())", 
            [$_POST['bank_name'], $_POST['account_number'], $_POST['account_type'] ?? 'current', $_POST['current_balance'] ?? 0]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة الحساب البنكي']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
