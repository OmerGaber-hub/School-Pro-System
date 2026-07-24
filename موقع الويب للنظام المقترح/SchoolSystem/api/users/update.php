<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
try {
    if (!empty($_POST['password'])) {
        execute("UPDATE users SET username = ?, password = ?, full_name = ?, role = ?, status = ? WHERE id = ?", 
                [$_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'], $_POST['status'], $id]);
    } else {
        execute("UPDATE users SET username = ?, full_name = ?, role = ?, status = ? WHERE id = ?", 
                [$_POST['username'], $_POST['full_name'], $_POST['role'], $_POST['status'], $id]);
    }
    echo json_encode(['success' => true, 'message' => 'تم تحديث المستخدم']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
