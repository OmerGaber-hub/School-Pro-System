<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$date = $input['date'] ?? date('Y-m-d');
$attendance = $input['attendance'] ?? [];

if (empty($attendance)) {
    echo json_encode(['success' => false, 'message' => 'لا توجد بيانات']);
    exit;
}

try {
    foreach ($attendance as $item) {
        $type = $item['type'];
        $id = $item['id'];
        $status = $item['status'];
        $checkIn = $item['check_in'] ?: null;
        $checkOut = $item['check_out'] ?: null;
        
        if ($type == 'employee') {
            $existing = fetchOne("SELECT id FROM staff_attendance WHERE employee_id = ? AND attendance_date = ?", [$id, $date]);
            if ($existing) {
                execute("UPDATE staff_attendance SET status = ?, check_in = ?, check_out = ? WHERE id = ?", 
                        [$status, $checkIn, $checkOut, $existing['id']]);
            } else {
                execute("INSERT INTO staff_attendance (employee_id, attendance_date, status, check_in, check_out, created_at) VALUES (?, ?, ?, ?, ?, NOW())", 
                        [$id, $date, $status, $checkIn, $checkOut]);
            }
        } else {
            $existing = fetchOne("SELECT id FROM staff_attendance WHERE teacher_id = ? AND attendance_date = ?", [$id, $date]);
            if ($existing) {
                execute("UPDATE staff_attendance SET status = ?, check_in = ?, check_out = ? WHERE id = ?", 
                        [$status, $checkIn, $checkOut, $existing['id']]);
            } else {
                execute("INSERT INTO staff_attendance (teacher_id, attendance_date, status, check_in, check_out, created_at) VALUES (?, ?, ?, ?, ?, NOW())", 
                        [$id, $date, $status, $checkIn, $checkOut]);
            }
        }
    }
    echo json_encode(['success' => true, 'message' => 'تم حفظ الحضور بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
