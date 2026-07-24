<?php
/**
 * API - جلب بيانات طالب (مع تشخيص)
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'معرف الطالب مطلوب']);
    exit;
}

// جلب الطالب مباشرة
$student = fetchOne("SELECT * FROM students WHERE id = ?", [$id]);

if (!$student) {
    // التحقق من عدد الطلاب
    $count = fetchOne("SELECT COUNT(*) as c FROM students")['c'];
    $lastStudent = fetchOne("SELECT id, full_name FROM students ORDER BY id DESC LIMIT 1");
    
    echo json_encode([
        'success' => false, 
        'message' => 'الطالب غير موجود',
        'debug' => [
            'requested_id' => $id,
            'total_students' => $count,
            'last_student' => $lastStudent
        ]
    ]);
    exit;
}

// جلب البيانات الكاملة
$fullData = getStudentById($id);

echo json_encode([
    'success' => true, 
    'data' => $fullData ?: $student
]);
