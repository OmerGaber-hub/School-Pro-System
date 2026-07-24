<?php
/**
 * ملف الاتصال بقاعدة البيانات - محسّن
 * Database Connection with Helper Functions - Improved
 */

// بدء الجلسة
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'school_management');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// إنشاء اتصال PDO
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $db = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // في حالة الخطأ، إرجاع null
            error_log("Database connection error: " . $e->getMessage());
            return null;
        }
    }
    
    return $db;
}

// ==========================================
// دوال المساعدة للاستعلامات
// ==========================================

/**
 * جلب صف واحد
 */
function fetchOne($sql, $params = []) {
    $db = getDB();
    if (!$db) return null;
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Query error: " . $e->getMessage());
        return null;
    }
}

/**
 * جلب جميع الصفوف
 */
function fetchAll($sql, $params = []) {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Query error: " . $e->getMessage());
        return [];
    }
}

/**
 * تنفيذ استعلام (INSERT, UPDATE, DELETE)
 */
function execute($sql, $params = []) {
    $db = getDB();
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
    } catch (Exception $e) {
        error_log("Execute error: " . $e->getMessage());
        return false;
    }
}

/**
 * جلب آخر ID مدرج
 */
function lastInsertId() {
    $db = getDB();
    if (!$db) return 0;
    return $db->lastInsertId();
}

// ==========================================
// دوال الإحصائيات
// ==========================================

/**
 * عدد الطلاب
 */
function getStudentsCount($status = null) {
    $sql = "SELECT COUNT(*) as count FROM students";
    if ($status) {
        $sql .= " WHERE status = ?";
        $result = fetchOne($sql, [$status]);
    } else {
        $result = fetchOne($sql);
    }
    return $result ? (int)$result['count'] : 0;
}

/**
 * عدد الطلاب حسب المرحلة
 */
function getStudentsCountByStage($stage = 'basic') {
    if ($stage === 'basic') {
        $sql = "SELECT COUNT(*) as count FROM students s 
                JOIN classes c ON s.class_id = c.id 
                JOIN levels l ON c.level_id = l.id 
                WHERE l.level_order <= 9 AND s.status = 'active'";
    } else {
        $sql = "SELECT COUNT(*) as count FROM students s 
                JOIN classes c ON s.class_id = c.id 
                JOIN levels l ON c.level_id = l.id 
                WHERE l.level_order > 9 AND s.status = 'active'";
    }
    $result = fetchOne($sql);
    return $result ? (int)$result['count'] : 0;
}

/**
 * عدد المعلمين
 */
function getTeachersCount($status = 'active') {
    $sql = "SELECT COUNT(*) as count FROM teachers WHERE status = ?";
    $result = fetchOne($sql, [$status]);
    return $result ? (int)$result['count'] : 0;
}

/**
 * عدد الفصول
 */
function getClassesCount() {
    $result = fetchOne("SELECT COUNT(*) as count FROM classes");
    return $result ? (int)$result['count'] : 0;
}

/**
 * إجمالي الرسوم
 */
function getTotalFees($academicYearId = null) {
    $sql = "SELECT COALESCE(SUM(net_amount), 0) as total FROM student_fees";
    if ($academicYearId) {
        $sql .= " WHERE academic_year_id = ?";
        $result = fetchOne($sql, [$academicYearId]);
    } else {
        $result = fetchOne($sql);
    }
    return $result ? (float)$result['total'] : 0;
}

/**
 * إجمالي المدفوعات
 */
function getTotalPayments() {
    $result = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments");
    return $result ? (float)$result['total'] : 0;
}

// ==========================================
// دوال جلب البيانات
// ==========================================

/**
 * جلب الصفوف (المستويات)
 */
function getLevels() {
    return fetchAll("SELECT * FROM levels ORDER BY level_order");
}

/**
 * جلب الفصول/الشُعب
 */
function getClasses($levelId = null) {
    $sql = "SELECT c.*, l.level_name, l.level_order,
            (SELECT COUNT(*) FROM students WHERE class_id = c.id AND status = 'active') as students_count
            FROM classes c 
            LEFT JOIN levels l ON c.level_id = l.id";
    
    if ($levelId) {
        $sql .= " WHERE c.level_id = ?";
        $sql .= " ORDER BY l.level_order, c.section";
        return fetchAll($sql, [$levelId]);
    }
    
    $sql .= " ORDER BY l.level_order, c.section";
    return fetchAll($sql);
}

/**
 * جلب الطلاب
 */
function getStudents($filters = [], $limit = 50, $offset = 0) {
    $sql = "SELECT s.*, c.class_name, c.section, l.level_name, 
            g.full_name as guardian_name, g.phone as guardian_phone
            FROM students s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN levels l ON c.level_id = l.id
            LEFT JOIN guardians g ON s.guardian_id = g.id
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['status'])) {
        $sql .= " AND s.status = ?";
        $params[] = $filters['status'];
    }
    
    if (!empty($filters['class_id'])) {
        $sql .= " AND s.class_id = ?";
        $params[] = $filters['class_id'];
    }
    
    if (!empty($filters['level_id'])) {
        $sql .= " AND c.level_id = ?";
        $params[] = $filters['level_id'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (s.full_name LIKE ? OR s.student_code LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    
    $sql .= " ORDER BY s.id DESC LIMIT $limit OFFSET $offset";
    
    return fetchAll($sql, $params);
}

/**
 * جلب المعلمين
 */
function getTeachers($status = null, $limit = 50, $offset = 0) {
    $sql = "SELECT * FROM teachers";
    $params = [];
    
    if ($status) {
        $sql .= " WHERE status = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";
    
    return fetchAll($sql, $params);
}

/**
 * جلب آخر المدفوعات
 */
function getRecentPayments($limit = 10) {
    return fetchAll("SELECT p.*, s.full_name as student_name, sf.id as fee_id
                     FROM payments p
                     LEFT JOIN students s ON p.student_id = s.id
                     LEFT JOIN student_fees sf ON p.student_fee_id = sf.id
                     ORDER BY p.created_at DESC
                     LIMIT ?", [$limit]);
}

/**
 * جلب آخر الطلاب المسجلين
 */
function getRecentStudents($limit = 5) {
    return fetchAll("SELECT s.*, c.class_name, c.section, l.level_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN levels l ON c.level_id = l.id
                     ORDER BY s.id DESC
                     LIMIT ?", [$limit]);
}

// ==========================================
// دوال CRUD
// ==========================================

/**
 * إضافة طالب جديد
 */
function addStudent($data) {
    // توليد كود الطالب
    $lastStudent = fetchOne("SELECT student_code FROM students ORDER BY id DESC LIMIT 1");
    $lastCode = 0;
    if ($lastStudent && $lastStudent['student_code']) {
        $lastCode = intval(substr($lastStudent['student_code'], 3));
    }
    $newCode = 'STU' . str_pad($lastCode + 1, 4, '0', STR_PAD_LEFT);
    
    $sql = "INSERT INTO students (student_code, full_name, national_id, birth_date, gender, class_id, 
            guardian_id, guardian_relation, phone, address, enrollment_date, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE(), 'active', NOW())";
    
    $result = execute($sql, [
        $newCode,
        $data['full_name'],
        $data['national_id'] ?? null,
        $data['birth_date'],
        $data['gender'],
        $data['class_id'],
        $data['guardian_id'] ?? null,
        $data['guardian_relation'] ?? null,
        $data['phone'] ?? null,
        $data['address'] ?? null
    ]);
    
    return $result ? lastInsertId() : 0;
}

/**
 * تحديث طالب
 */
function updateStudent($id, $data) {
    $sql = "UPDATE students SET full_name = ?, national_id = ?, birth_date = ?, gender = ?, 
            class_id = ?, phone = ?, address = ?, status = ?, updated_at = NOW() WHERE id = ?";
    
    return execute($sql, [
        $data['full_name'],
        $data['national_id'] ?? null,
        $data['birth_date'],
        $data['gender'],
        $data['class_id'],
        $data['phone'] ?? null,
        $data['address'] ?? null,
        $data['status'] ?? 'active',
        $id
    ]);
}

/**
 * حذف طالب
 */
function deleteStudent($id) {
    return execute("DELETE FROM students WHERE id = ?", [$id]);
}

/**
 * إضافة ولي أمر
 */
function addGuardian($data) {
    $sql = "INSERT INTO guardians (full_name, phone, phone2, email, address, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
    $result = execute($sql, [
        $data['full_name'],
        $data['phone'],
        $data['phone2'] ?? null,
        $data['email'] ?? null,
        $data['address'] ?? null
    ]);
    return $result ? lastInsertId() : 0;
}

/**
 * جلب طالب بالـ ID
 */
function getStudentById($id) {
    return fetchOne("SELECT s.*, s.phone as student_phone, c.class_name, c.section, l.level_name, 
                     g.full_name as guardian_name, g.phone as guardian_phone, s.guardian_relation
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN levels l ON c.level_id = l.id
                     LEFT JOIN guardians g ON s.guardian_id = g.id
                     WHERE s.id = ?", [$id]);
}
