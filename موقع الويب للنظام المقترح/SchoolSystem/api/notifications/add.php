<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO notifications (title, message, type, user_id, created_at) VALUES (?, ?, ?, ?, NOW())", 
            [$_POST['title'], $_POST['message'], $_POST['type'] ?? 'info', $_SESSION['user_id'] ?? 1]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة الإشعار']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
