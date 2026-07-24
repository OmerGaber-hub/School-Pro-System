<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    $bookId = $_POST['book_id'];
    // التحقق من التوافر
    $book = fetchOne("SELECT available_copies FROM books WHERE id = ?", [$bookId]);
    if (!$book || $book['available_copies'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'لا توجد نسخ متاحة']); exit;
    }
    
    // تسجيل الاستعارة
    execute("INSERT INTO borrowings (book_id, student_id, borrow_date, due_date, status, created_by) VALUES (?, ?, ?, ?, 'active', ?)", 
            [$bookId, $_POST['student_id'], $_POST['borrow_date'], $_POST['due_date'], $_SESSION['user_id'] ?? 1]);
            
    // تحديث النسخ
    execute("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?", [$bookId]);
    
    echo json_encode(['success' => true, 'message' => 'تم تسجيل الاستعارة']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
