<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success' => false]); exit; }
try {
    $book = fetchOne("SELECT id FROM borrowings WHERE book_id = ? AND status = 'active'", [$id]);
    if ($book) { echo json_encode(['success' => false, 'message' => 'لا يمكن حذف الكتاب لوجود نسخ مستعارة']); exit; }
    execute("DELETE FROM books WHERE id = ?", [$id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
