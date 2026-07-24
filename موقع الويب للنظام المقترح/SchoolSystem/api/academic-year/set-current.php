<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
try {
    execute("UPDATE academic_years SET is_current = 0");
    execute("UPDATE academic_years SET is_current = 1 WHERE id = ?", [$id]);
    echo json_encode(['success' => true, 'message' => 'تم تعيين السنة الحالية']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
