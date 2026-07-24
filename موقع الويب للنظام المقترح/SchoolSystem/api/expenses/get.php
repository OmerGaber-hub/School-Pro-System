<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
$exp = fetchOne("SELECT * FROM expenses WHERE id = ?", [$id]);
echo json_encode($exp ? ['success' => true, 'data' => $exp] : ['success' => false]);
