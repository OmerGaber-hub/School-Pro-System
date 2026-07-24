<?php
/**
 * دوال الأمان والتحقق
 * Security and Validation Functions
 */

// توليد توكن CSRF
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// التحقق من توكن CSRF
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// حقل CSRF مخفي للنماذج
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

// تشفير كلمة المرور
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// التحقق من كلمة المرور
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// تنظيف المدخلات
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// التحقق من البريد الإلكتروني
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// التحقق من رقم الهاتف (يمني)
function isValidPhone($phone) {
    // أرقام يمنية: 77X, 78X, 73X, 71X, 70X
    return preg_match('/^(77|78|73|71|70)\d{7}$/', preg_replace('/\D/', '', $phone));
}

// التحقق من رقم الهوية
function isValidNationalId($id) {
    return preg_match('/^\d{10,15}$/', $id);
}

// التحقق من التاريخ
function isValidDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// التحقق من الرقم
function isPositiveNumber($num) {
    return is_numeric($num) && $num > 0;
}

// تسجيل النشاط
function logActivity($userId, $action, $details = '') {
    global $pdo;
    try {
        $stmt = getDB()->prepare("INSERT INTO activity_log (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (Exception $e) {
        // تجاهل الخطأ إذا الجدول غير موجود
    }
}

// التحقق من صلاحية المستخدم
function hasPermission($requiredRole) {
    $roleHierarchy = [
        'admin' => 5,
        'manager' => 4,
        'accountant' => 3,
        'teacher' => 2,
        'viewer' => 1
    ];
    
    $userRole = $_SESSION['user_role'] ?? 'viewer';
    $userLevel = $roleHierarchy[$userRole] ?? 0;
    $requiredLevel = $roleHierarchy[$requiredRole] ?? 0;
    
    return $userLevel >= $requiredLevel;
}

// التحقق من تسجيل الدخول
function requireLogin() {
    if (!isset($_SESSION['user_id']) || !$_SESSION['user_id']) {
        header('Location: /ERD/login.php');
        exit;
    }
}

// التحقق من الصلاحية أو التوجيه
function requirePermission($role) {
    requireLogin();
    if (!hasPermission($role)) {
        header('Location: /ERD/pages/dashboard.php?error=' . urlencode('ليس لديك صلاحية للوصول'));
        exit;
    }
}
