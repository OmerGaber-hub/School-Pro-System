<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$person = $_POST['person'] ?? '';
list($type, $id) = explode('_', $person);

try {
    if ($type == 'employee') {
        execute("INSERT INTO vacations (employee_id, vacation_type, start_date, end_date, reason, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())", 
                [$id, $_POST['vacation_type'], $_POST['start_date'], $_POST['end_date'], $_POST['reason'] ?? '']);
    } else {
        execute("INSERT INTO vacations (teacher_id, vacation_type, start_date, end_date, reason, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())", 
                [$id, $_POST['vacation_type'], $_POST['start_date'], $_POST['end_date'], $_POST['reason'] ?? '']);
    }
    echo json_encode(['success' => true, 'message' => 'تم تقديم طلب الإجازة']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
