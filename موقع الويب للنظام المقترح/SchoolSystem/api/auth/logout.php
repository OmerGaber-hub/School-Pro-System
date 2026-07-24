<?php
/**
 * API - تسجيل الخروج
 * Logout API
 */
session_start();

// حذف جميع بيانات الجلسة
$_SESSION = array();

// حذف كوكي الجلسة
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// تدمير الجلسة
session_destroy();

// التوجيه لصفحة تسجيل الدخول
header('Location: /ERD/login.php?success=' . urlencode('تم تسجيل الخروج بنجاح'));
exit;
