<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    $borrowId = $_POST['id'];
    $borrow = fetchOne("SELECT book_id FROM borrowings WHERE id = ? AND status != 'returned'", [$borrowId]);
    if (!$borrow) { echo json_encode(['success' => false, 'message' => 'عملية غير صالحة']); exit; }
    
    execute("UPDATE borrowings SET status = 'returned', return_date = CURDATE() WHERE id = ?", [$borrowId]);
    execute("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?", [$borrow['book_id']]);
    
    echo json_encode(['success' => true, 'message' => 'تم إرجاع الكتاب']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
