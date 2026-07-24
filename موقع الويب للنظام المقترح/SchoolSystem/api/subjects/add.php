<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

try {
    $code = strtoupper($_POST['subject_code'] ?? substr($_POST['subject_name'], 0, 3));
    execute("INSERT INTO subjects (subject_name, subject_code, level_id, max_score, pass_score, weekly_hours) VALUES (?, ?, ?, ?, ?, ?)", 
            [$_POST['subject_name'], $code, $_POST['level_id'] ?: null, $_POST['max_score'] ?? 100, $_POST['pass_score'] ?? 50, $_POST['weekly_hours'] ?? 2]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة المادة بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
