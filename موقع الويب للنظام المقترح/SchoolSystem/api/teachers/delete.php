<?php
/**
 * API - حذف معلم
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']);
    exit;
}

try {
    $result = execute("DELETE FROM teachers WHERE id = ?", [$id]);
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم حذف المعلم بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في الحذف']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
