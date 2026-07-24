<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO academic_years (year_name, start_date, end_date, is_current, created_at) VALUES (?, ?, ?, ?, NOW())", 
            [$_POST['year_name'], $_POST['start_date'], $_POST['end_date'], isset($_POST['is_current']) ? 1 : 0]);
    if (isset($_POST['is_current'])) {
        $id = getDB()->lastInsertId();
        execute("UPDATE academic_years SET is_current = 0 WHERE id != ?", [$id]);
    }
    echo json_encode(['success' => true, 'message' => 'تم إضافة السنة الدراسية']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
