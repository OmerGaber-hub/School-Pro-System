<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }
try {
    execute("UPDATE employees SET full_name = ?, national_id = ?, department = ?, job_title = ?, 
             phone = ?, email = ?, hire_date = ?, salary = ?, updated_at = NOW() WHERE id = ?", 
            [$_POST['full_name'], $_POST['national_id'] ?? null, $_POST['department'] ?? 'admin', 
             $_POST['job_title'] ?? null, $_POST['phone'], $_POST['email'] ?? null, 
             $_POST['hire_date'] ?? null, $_POST['salary'] ?? 0, $id]);
    echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات الموظف بنجاح']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
