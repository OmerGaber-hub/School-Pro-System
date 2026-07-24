<?php
/**
 * API - استعادة نسخة احتياطية
 * Restore Backup API
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
require_once '../../config/permissions.php';

// التحقق من الصلاحية (مدير فقط)
requirePermission('manage_settings');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'فشل رفع الملف']);
    exit;
}

$file = $_FILES['backup_file']['tmp_name'];
$ext = pathinfo($_FILES['backup_file']['name'], PATHINFO_EXTENSION);

if ($ext !== 'sql') {
    echo json_encode(['success' => false, 'message' => 'يجب أن يكون الملف بصيغة SQL']);
    exit;
}

try {
    // قراءة الملف
    $sql = file_get_contents($file);
    
    // تقسيم الملف إلى أوامر (بافتراض أن كل أمر ينتهي بـ ;)
    // ملاحظة: هذا تطبيق بسيط وقد لا يعمل مع ملفات SQL المعقدة جداً
    $commands = explode(';', $sql);
    
    foreach ($commands as $command) {
        $command = trim($command);
        if ($command) {
            execute($command);
        }
    }
    
    logActivity('restore_backup', 'system', null, null, ['file' => $_FILES['backup_file']['name']]);
    
    echo json_encode(['success' => true, 'message' => 'تم استعادة النسخة الاحتياطية بنجاح']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ أثناء الاستعادة: ' . $e->getMessage()]);
}
