<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }

try {
    execute("DELETE FROM payments WHERE id = ?", [$id]);
    echo json_encode(['success' => true, 'message' => 'تم حذف الدفعة']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
