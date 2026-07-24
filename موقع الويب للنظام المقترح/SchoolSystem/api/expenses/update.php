<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
try {
    execute("UPDATE expenses SET description = ?, amount = ?, category = ?, expense_date = ?, notes = ? WHERE id = ?", 
            [$_POST['description'], $_POST['amount'], $_POST['category'], $_POST['expense_date'], $_POST['notes'] ?? '', $id]);
    echo json_encode(['success' => true, 'message' => 'تم تحديث المصروف']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
