<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']); exit; }

$subject = fetchOne("SELECT * FROM subjects WHERE id = ?", [$id]);
echo json_encode($subject ? ['success' => true, 'data' => $subject] : ['success' => false, 'message' => 'غير موجود']);
