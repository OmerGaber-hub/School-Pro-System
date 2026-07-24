<?php
/**
 * API - إضافة معلم
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

try {
    // توليد كود المعلم
    $last = fetchOne("SELECT teacher_code FROM teachers ORDER BY id DESC LIMIT 1");
    $lastCode = $last ? intval(substr($last['teacher_code'], 3)) : 0;
    $newCode = 'TCH' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
    
    $sql = "INSERT INTO teachers (teacher_code, full_name, national_id, specialization, qualification, 
            phone, email, address, hire_date, salary, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())";
    
    $result = execute($sql, [
        $newCode,
        $_POST['full_name'],
        $_POST['national_id'] ?? null,
        $_POST['specialization'] ?? null,
        $_POST['qualification'] ?? null,
        $_POST['phone'] ?? null,
        $_POST['email'] ?? null,
        $_POST['address'] ?? null,
        $_POST['hire_date'] ?? date('Y-m-d'),
        $_POST['salary'] ?? 0
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم إضافة المعلم بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في الإضافة']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
