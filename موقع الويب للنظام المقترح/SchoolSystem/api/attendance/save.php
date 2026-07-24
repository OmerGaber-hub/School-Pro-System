<?php
/**
 * API - حفظ حضور الطلاب
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['class_id']) || empty($input['date'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

$classId = $input['class_id'];
$date = $input['date'];
$attendance = $input['attendance'] ?? [];

try {
    foreach ($attendance as $studentId => $status) {
        // التحقق من وجود سجل سابق
        $existing = fetchOne("SELECT id FROM student_attendance WHERE student_id = ? AND attendance_date = ?", 
                             [$studentId, $date]);
        
        if ($existing) {
            // تحديث
            execute("UPDATE student_attendance SET status = ? WHERE id = ?", [$status, $existing['id']]);
        } else {
            // إضافة جديد
            execute("INSERT INTO student_attendance (student_id, class_id, attendance_date, status, recorded_by) 
                     VALUES (?, ?, ?, ?, ?)", 
                    [$studentId, $classId, $date, $status, $_SESSION['user_id'] ?? 1]);
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'تم حفظ الحضور بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
