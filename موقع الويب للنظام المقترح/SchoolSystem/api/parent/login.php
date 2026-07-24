<?php
/**
 * API - دخول ولي الأمر
 */
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ERD/pages/parent/login.php');
    exit;
}

$phone = $_POST['phone'] ?? '';

// البحث عن طالب مرتبط بهذا الرقم
// سنعتبر رقم الهاتف هو المعرف لولي الأمر، وسنجلب جميع الطلاب المرتبطين به
$student = fetchOne("SELECT guardian_name, guardian_phone FROM students WHERE guardian_phone = ? LIMIT 1", [$phone]);

if ($student) {
    $_SESSION['parent_phone'] = $phone;
    $_SESSION['parent_name'] = $student['guardian_name'];
    $_SESSION['parent_id'] = $phone; // Using phone as ID for simplicity
    
    header('Location: /ERD/pages/parent/dashboard.php');
} else {
    header('Location: /ERD/pages/parent/login.php?error=' . urlencode('رقم الهاتف غير مسجل في النظام'));
}
