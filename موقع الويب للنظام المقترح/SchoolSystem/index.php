<?php
/**
 * الصفحة الرئيسية
 * يتحقق من تسجيل الدخول ويوجه المستخدم
 */
session_start();

// التحقق من تسجيل الدخول
if (isset($_SESSION['user_id']) && $_SESSION['user_id']) {
    // موجه للوحة التحكم
    header('Location: /ERD/pages/dashboard.php');
} else {
    // موجه لصفحة تسجيل الدخول
    header('Location: /ERD/login.php');
}
exit;
