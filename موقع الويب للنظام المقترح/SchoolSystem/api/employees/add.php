<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    $last = fetchOne("SELECT employee_code FROM employees ORDER BY id DESC LIMIT 1");
    $lastCode = $last ? intval(substr($last['employee_code'], 3)) : 0;
    $newCode = 'EMP' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
    
    execute("INSERT INTO employees (employee_code, full_name, national_id, department, job_title, phone, email, hire_date, salary, status, created_at) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())", 
            [$newCode, $_POST['full_name'], $_POST['national_id'] ?? null, $_POST['department'] ?? 'admin', 
             $_POST['job_title'] ?? null, $_POST['phone'], $_POST['email'] ?? null, 
             $_POST['hire_date'] ?? date('Y-m-d'), $_POST['salary'] ?? 0]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة الموظف بنجاح']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
