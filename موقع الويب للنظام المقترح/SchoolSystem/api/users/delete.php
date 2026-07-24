<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
require_once '../../config/permissions.php';
requirePermission('manage_users'); // Must be admin

$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }

// حماية المستخدم الإداري الأساسي
$user = fetchOne("SELECT username FROM users WHERE id = ?", [$id]);
if ($user && $user['username'] === 'admin') {
    echo json_encode(['success' => false, 'message' => 'لا يمكن حذف المدير الرئيسي']); exit;
}

try {
    execute("DELETE FROM users WHERE id = ?", [$id]);
    logActivity('delete_user', 'users', $id);
    echo json_encode(['success' => true]);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
