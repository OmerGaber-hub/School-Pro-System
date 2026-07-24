<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
$year = fetchOne("SELECT is_current FROM academic_years WHERE id = ?", [$id]);
if ($year && $year['is_current']) {
    echo json_encode(['success' => false, 'message' => 'لا يمكن حذف السنة الحالية']);
    exit;
}
try { execute("DELETE FROM academic_years WHERE id = ?", [$id]); echo json_encode(['success' => true]); 
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
