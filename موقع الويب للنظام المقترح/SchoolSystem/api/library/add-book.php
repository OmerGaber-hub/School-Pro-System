<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    execute("INSERT INTO books (title, author, category, shelf_location, copies_count, available_copies, publish_year, added_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 
            [$_POST['title'], $_POST['author'], $_POST['category'], $_POST['shelf_location'], 
             $_POST['copies_count'], $_POST['copies_count'], $_POST['publish_year'] ?? null, $_SESSION['user_id'] ?? 1]);
    echo json_encode(['success' => true, 'message' => 'تم إضافة الكتاب']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
