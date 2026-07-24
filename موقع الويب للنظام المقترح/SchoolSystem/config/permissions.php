<?php
/**
 * نظام الصلاحيات
 * Permissions System
 */

/**
 * التحقق من صلاحية المستخدم
 * @param string $permission اسم الصلاحية
 * @return bool
 */
function hasPermission($permission) {
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    
    $role = $_SESSION['user_role'];
    
    // المدير لديه جميع الصلاحيات
    if ($role === 'admin') {
        return true;
    }
    
    // جلب صلاحيات الدور من قاعدة البيانات
    $perm = fetchOne("SELECT * FROM role_permissions WHERE role = ? AND permission_name = ?", [$role, $permission]);
    
    return $perm !== null;
}

/**
 * جلب جميع صلاحيات المستخدم
 * @return array
 */
function getUserPermissions() {
    if (!isset($_SESSION['user_role'])) {
        return [];
    }
    
    $role = $_SESSION['user_role'];
    
    // المدير لديه جميع الصلاحيات
    if ($role === 'admin') {
        $perms = fetchAll("SELECT permission_name FROM permissions");
        return array_column($perms, 'permission_name');
    }
    
    $perms = fetchAll("SELECT permission_name FROM role_permissions WHERE role = ?", [$role]);
    return array_column($perms, 'permission_name');
}

/**
 * التحقق من صلاحية والتوجيه إذا لا يملكها
 * @param string $permission
 * @param string $redirect
 */
function requirePermission($permission, $redirect = '/ERD/pages/dashboard.php') {
    if (!hasPermission($permission)) {
        header('Location: ' . $redirect . '?error=' . urlencode('ليس لديك صلاحية للوصول لهذه الصفحة'));
        exit;
    }
}

/**
 * تسجيل نشاط في السجل
 * @param string $action
 * @param string $table
 * @param int $recordId
 * @param array|null $oldValues
 * @param array|null $newValues
 */
function logActivity($action, $table = null, $recordId = null, $oldValues = null, $newValues = null) {
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    
    try {
        execute("INSERT INTO activity_log (user_id, action, table_name, record_id, old_values, new_values, ip_address) 
                 VALUES (?, ?, ?, ?, ?, ?, ?)", 
                [$userId, $action, $table, $recordId, 
                 $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                 $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                 $ip]);
    } catch (Exception $e) {
        // تجاهل أخطاء التسجيل
    }
}

/**
 * جلب المواد المتاحة لصف معين
 * @param int $levelId
 * @return array
 */
function getSubjectsByLevel($levelId) {
    return fetchAll("SELECT s.* FROM subjects s
                     INNER JOIN subject_levels sl ON s.id = sl.subject_id
                     WHERE sl.level_id = ?
                     ORDER BY s.subject_name", [$levelId]);
}

/**
 * جلب المواد المتاحة لفصل معين (عبر الصف)
 * @param int $classId
 * @return array
 */
function getSubjectsByClass($classId) {
    return fetchAll("SELECT s.* FROM subjects s
                     INNER JOIN subject_levels sl ON s.id = sl.subject_id
                     INNER JOIN classes c ON sl.level_id = c.level_id
                     WHERE c.id = ?
                     ORDER BY s.subject_name", [$classId]);
}

/**
 * التحقق من أن المادة متاحة للصف
 * @param int $subjectId
 * @param int $levelId
 * @return bool
 */
function isSubjectAvailableForLevel($subjectId, $levelId) {
    $result = fetchOne("SELECT id FROM subject_levels WHERE subject_id = ? AND level_id = ?", [$subjectId, $levelId]);
    return $result !== null;
}
