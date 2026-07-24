<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
$emp = fetchOne("SELECT * FROM employees WHERE id = ?", [$id]);
echo json_encode($emp ? ['success' => true, 'data' => $emp] : ['success' => false, 'message' => 'غير موجود']);
