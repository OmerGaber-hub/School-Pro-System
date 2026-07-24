<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }
try {
    execute("DELETE FROM fee_types WHERE id = ?", [$id]);
    echo json_encode(['success' => true, 'message' => 'تم الحذف بنجاح']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
