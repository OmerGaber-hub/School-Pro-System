<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
$empType = $_POST['emp_type'] ?? 'employee';
$employeeId = $empType == 'employee' ? ($_POST['employee_id'] ?? null) : null;
$teacherId = $empType == 'teacher' ? ($_POST['teacher_id'] ?? null) : null;
try {
    execute("INSERT INTO evaluations (employee_id, teacher_id, evaluation_period, performance_score, attendance_score, behavior_score, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())", 
            [$employeeId, $teacherId, $_POST['evaluation_period'] ?? '', $_POST['performance_score'], $_POST['attendance_score'], $_POST['behavior_score'], $_POST['notes'] ?? '']);
    echo json_encode(['success' => true, 'message' => 'تم إضافة التقييم']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
