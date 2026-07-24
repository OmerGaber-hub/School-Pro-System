<?php
/**
 * الهيدر الرئيسي
 * نظام إدارة مدرسة مكة الأهلية
 */

// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تعيين بيانات المستخدم الافتراضية إذا لم تكن موجودة
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'مدير النظام';
    $_SESSION['user_role'] = 'مدير';
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = $pageTitle ?? 'لوحة التحكم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - مدرسة مكة الأهلية</title>
    <link rel="stylesheet" href="/ERD/assets/css/style.css">
    <link rel="stylesheet" href="/ERD/assets/css/enhancements.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
