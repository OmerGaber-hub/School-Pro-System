<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO expenses (description, amount, category, expense_date, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())", 
            [$_POST['description'], $_POST['amount'], $_POST['category'] ?? 'other', $_POST['expense_date'] ?? date('Y-m-d'), $_POST['notes'] ?? '', $_SESSION['user_id'] ?? 1]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة المصروف']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
