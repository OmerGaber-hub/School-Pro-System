<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO fee_types (fee_name, default_amount, is_mandatory, created_at) VALUES (?, ?, ?, NOW())", 
            [$_POST['fee_name'], $_POST['default_amount'], $_POST['is_mandatory'] ?? 0]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة نوع الرسوم بنجاح']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
