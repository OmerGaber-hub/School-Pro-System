<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
try {
    $existing = fetchOne("SELECT id FROM school_settings WHERE id = 1");
    if ($existing) {
        execute("UPDATE school_settings SET school_name = ?, school_name_en = ?, address = ?, phone = ?, email = ?, website = ?, principal_name = ?, established_year = ?, updated_at = NOW() WHERE id = 1", 
                [$_POST['school_name'], $_POST['school_name_en'] ?? '', $_POST['address'] ?? '', $_POST['phone'] ?? '', $_POST['email'] ?? '', $_POST['website'] ?? '', $_POST['principal_name'] ?? '', $_POST['established_year'] ?? '']);
    } else {
        execute("INSERT INTO school_settings (id, school_name, school_name_en, address, phone, email, website, principal_name, established_year) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?)", 
                [$_POST['school_name'], $_POST['school_name_en'] ?? '', $_POST['address'] ?? '', $_POST['phone'] ?? '', $_POST['email'] ?? '', $_POST['website'] ?? '', $_POST['principal_name'] ?? '', $_POST['established_year'] ?? '']);
    }
    echo json_encode(['success' => true, 'message' => 'تم حفظ بيانات المدرسة']);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
