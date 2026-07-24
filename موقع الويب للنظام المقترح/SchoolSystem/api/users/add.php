<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO users (username, password, full_name, role, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())", 
            [$_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'] ?? 'viewer', $_POST['status'] ?? 'active']);
    echo json_encode(['success' => true, 'message' => 'تم إضافة المستخدم']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
