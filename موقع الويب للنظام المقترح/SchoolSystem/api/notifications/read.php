<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if ($id) {
    try { execute("UPDATE notifications SET is_read = 1 WHERE id = ?", [$id]); } catch (Exception $e) {}
}
echo json_encode(['success' => true]);
