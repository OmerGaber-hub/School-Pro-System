<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO student_behavior (student_id, behavior_type, points, description, created_by, created_at) VALUES (?, ?, ?, ?, ?, NOW())", 
            [$_POST['student_id'], $_POST['behavior_type'] ?? 'note', $_POST['points'] ?? 0, $_POST['description'], $_SESSION['user_id'] ?? 1]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة سجل السلوك']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
