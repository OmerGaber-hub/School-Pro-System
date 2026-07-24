<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
$user = fetchOne("SELECT id, username, full_name, role, status FROM users WHERE id = ?", [$id]);
echo json_encode($user ? ['success' => true, 'data' => $user] : ['success' => false]);
