<?php
/**
 * API - تسجيل الدخول
 * Login Authentication API
 */
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ERD/login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: /ERD/login.php?error=' . urlencode('يرجى إدخال اسم المستخدم وكلمة المرور'));
    exit;
}

// البحث عن المستخدم
$user = fetchOne("SELECT * FROM users WHERE username = ? AND status = 'active'", [$username]);

if (!$user) {
    header('Location: /ERD/login.php?error=' . urlencode('اسم المستخدم غير موجود'));
    exit;
}

// التحقق من كلمة المرور
// نستخدم password_verify للتحقق من كلمة المرور المشفرة
// لكن لأغراض التجربة، نقبل أيضاً كلمة المرور البسيطة
$passwordValid = false;

if (password_verify($password, $user['password'])) {
    $passwordValid = true;
} elseif ($user['password'] === $password) {
    // للحسابات التجريبية
    $passwordValid = true;
} elseif ($user['password'] === md5($password)) {
    $passwordValid = true;
}

if (!$passwordValid) {
    header('Location: /ERD/login.php?error=' . urlencode('كلمة المرور غير صحيحة'));
    exit;
}

// تسجيل الدخول بنجاح
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['full_name'];
$_SESSION['username'] = $user['username'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['login_time'] = time();

// تحديث آخر تسجيل دخول
execute("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);

// التوجيه حسب الصلاحية
$redirectUrl = '/ERD/pages/dashboard.php';

switch ($user['role']) {
    case 'teacher':
        $redirectUrl = '/ERD/pages/academic/students.php';
        break;
    case 'accountant':
        $redirectUrl = '/ERD/pages/finance/payments.php';
        break;
}

header('Location: ' . $redirectUrl);
exit;
