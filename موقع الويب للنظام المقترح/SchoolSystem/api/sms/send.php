<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$target = $_POST['target'] ?? 'all';
$message = $_POST['message'] ?? '';
$classId = $_POST['class_id'] ?? '';
$customPhones = $_POST['phones'] ?? '';

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'الرجاء إدخال نص الرسالة']);
    exit;
}

try {
    $phones = [];
    
    if ($target === 'all') {
        // جلب جميع أرقام أولياء الأمور
        $students = fetchAll("SELECT guardian_phone FROM students WHERE status = 'active' AND guardian_phone IS NOT NULL AND guardian_phone != ''");
        foreach ($students as $s) { $phones[] = $s['guardian_phone']; }
    } elseif ($target === 'class' && $classId) {
        $students = fetchAll("SELECT guardian_phone FROM students WHERE class_id = ? AND status = 'active' AND guardian_phone IS NOT NULL", [$classId]);
        foreach ($students as $s) { $phones[] = $s['guardian_phone']; }
    } elseif ($target === 'custom') {
        $phones = array_filter(array_map('trim', explode(',', $customPhones)));
    }
    
    $phones = array_unique(array_filter($phones));
    $recipientsCount = count($phones);
    
    if ($recipientsCount == 0) {
        echo json_encode(['success' => false, 'message' => 'لا توجد أرقام للإرسال']);
        exit;
    }
    
    // تسجيل الرسالة (في التطبيق الحقيقي سيتم الإرسال عبر API خارجي)
    execute("INSERT INTO sms_log (message, target_type, recipients_count, status, sent_at, sent_by) VALUES (?, ?, ?, 'sent', NOW(), ?)", 
            [$message, $target, $recipientsCount, $_SESSION['user_id'] ?? 1]);
    
    echo json_encode(['success' => true, 'message' => 'تم إرسال الرسالة إلى ' . $recipientsCount . ' مستلم']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
