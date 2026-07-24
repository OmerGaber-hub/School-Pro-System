<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null; $status = $_GET['status'] ?? null;
if (!$id || !$status) { echo json_encode(['success' => false]); exit; }
try {
    execute("UPDATE vacations SET status = ? WHERE id = ?", [$status, $id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
