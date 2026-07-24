<?php
/**
 * API - جلب بيانات معلم
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']);
    exit;
}

$teacher = fetchOne("SELECT * FROM teachers WHERE id = ?", [$id]);

if ($teacher) {
    echo json_encode(['success' => true, 'data' => $teacher]);
} else {
    echo json_encode(['success' => false, 'message' => 'غير موجود']);
}
