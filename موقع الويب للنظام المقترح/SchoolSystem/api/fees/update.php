<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }
try {
    execute("UPDATE fee_types SET fee_name = ?, default_amount = ?, is_mandatory = ? WHERE id = ?", 
            [$_POST['fee_name'], $_POST['default_amount'], $_POST['is_mandatory'] ?? 0, $id]);
    echo json_encode(['success' => true, 'message' => 'تم تحديث نوع الرسوم بنجاح']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
