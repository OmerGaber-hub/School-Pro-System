<?php
/**
 * API - إضافة طالب (AJAX)
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

try {
    if (empty($_POST['full_name'])) {
        echo json_encode(['success' => false, 'message' => 'اسم الطالب مطلوب']);
        exit;
    }
    
    if (empty($_POST['class_id'])) {
        echo json_encode(['success' => false, 'message' => 'يجب اختيار الفصل']);
        exit;
    }
    
    // إضافة ولي الأمر
    $guardianId = 0;
    if (!empty($_POST['guardian_name']) && !empty($_POST['guardian_phone'])) {
        $guardianId = addGuardian([
            'full_name' => $_POST['guardian_name'],
            'phone' => $_POST['guardian_phone'],
            'phone2' => null,
            'email' => null,
            'address' => $_POST['address'] ?? null
        ]);
    }
    
    // إضافة الطالب
    $studentId = addStudent([
        'full_name' => $_POST['full_name'],
        'national_id' => $_POST['national_id'] ?? null,
        'birth_date' => $_POST['birth_date'] ?? date('Y-m-d'),
        'gender' => $_POST['gender'] ?? 'male',
        'class_id' => $_POST['class_id'],
        'guardian_id' => $guardianId ?: null,
        'guardian_relation' => $_POST['guardian_relation'] ?? 'father',
        'phone' => $_POST['guardian_phone'] ?? null,
        'address' => $_POST['address'] ?? null
    ]);
    
    if ($studentId) {
        echo json_encode(['success' => true, 'message' => 'تم إضافة الطالب بنجاح', 'id' => $studentId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في الإضافة']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
