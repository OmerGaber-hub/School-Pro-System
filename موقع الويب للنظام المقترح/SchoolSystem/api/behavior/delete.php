<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
try {
    execute("DELETE FROM student_behavior WHERE id = ?", [$id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
