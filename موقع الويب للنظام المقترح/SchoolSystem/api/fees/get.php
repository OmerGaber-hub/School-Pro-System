<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
$fee = fetchOne("SELECT * FROM fee_types WHERE id = ?", [$id]);
echo json_encode($fee ? ['success' => true, 'data' => $fee] : ['success' => false, 'message' => 'غير موجود']);
