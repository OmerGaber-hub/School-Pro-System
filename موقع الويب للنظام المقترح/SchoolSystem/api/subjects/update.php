<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }

try {
    execute("UPDATE subjects SET subject_name = ?, subject_code = ?, level_id = ?, max_score = ?, pass_score = ?, weekly_hours = ? WHERE id = ?", 
            [$_POST['subject_name'], $_POST['subject_code'] ?? '', $_POST['level_id'] ?: null, $_POST['max_score'] ?? 100, $_POST['pass_score'] ?? 50, $_POST['weekly_hours'] ?? 2, $id]);
    echo json_encode(['success' => true, 'message' => 'تم تحديث المادة بنجاح']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
