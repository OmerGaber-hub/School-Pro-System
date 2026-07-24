<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
require_once '../../config/permissions.php';

requirePermission('manage_users');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

try {
    $id = $_POST['id'] ?? '';
    $username = $_POST['username'];
    $fullName = $_POST['full_name'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $status = $_POST['status'] ?? 'active';
    
    // التحقق من اسم المستخدم
    $exists = fetchOne("SELECT id FROM users WHERE username = ? AND id != ?", [$username, $id ?: 0]);
    if ($exists) { echo json_encode(['success' => false, 'message' => 'اسم المستخدم موجود بالفعل']); exit; }
    
    if ($id) {
        // تحديث
        $sql = "UPDATE users SET username = ?, full_name = ?, role = ?, status = ?";
        $params = [$username, $fullName, $role, $status];
        
        if ($password) {
            $sql .= ", password = ?";
            // حفظ كلمة المرور مشفرة + نص عادي (لأننا في بيئة تطوير، يفضل إلغاء النص العادي في الإنتاج)
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        execute($sql, $params);
        logActivity('update_user', 'users', $id, null, ['username' => $username, 'role' => $role]);
    } else {
        // إضافة
        if (!$password) { echo json_encode(['success' => false, 'message' => 'كلمة المرور مطلوبة']); exit; }
        
        execute("INSERT INTO users (username, full_name, password, password_hash, role, status, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, NOW())", 
                [$username, $fullName, password_hash($password, PASSWORD_DEFAULT), password_hash($password, PASSWORD_DEFAULT), $role, $status]);
                
        logActivity('create_user', 'users', lastInsertId(), null, ['username' => $username]);
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) { echo json_encode(['success' => false, 'message' => $e->getMessage()]); }
