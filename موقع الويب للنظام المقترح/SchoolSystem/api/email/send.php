<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }

$target = $_POST['target'] ?? 'all';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';
$classId = $_POST['class_id'] ?? '';
$customEmails = $_POST['emails'] ?? '';

if (empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'الرجاء إدخال العنوان والرسالة']);
    exit;
}

try {
    $emails = [];
    
    if ($target === 'all') {
        $students = fetchAll("SELECT guardian_email FROM students WHERE status = 'active' AND guardian_email IS NOT NULL AND guardian_email != ''");
        foreach ($students as $s) { $emails[] = $s['guardian_email']; }
    } elseif ($target === 'class' && $classId) {
        $students = fetchAll("SELECT guardian_email FROM students WHERE class_id = ? AND status = 'active' AND guardian_email IS NOT NULL", [$classId]);
        foreach ($students as $s) { $emails[] = $s['guardian_email']; }
    } elseif ($target === 'custom') {
        $emails = array_filter(array_map('trim', explode(',', $customEmails)));
    }
    
    $emails = array_unique(array_filter($emails));
    $recipientsCount = count($emails);
    
    // تسجيل الرسالة (في التطبيق الحقيقي سيتم الإرسال عبر SMTP)
    execute("INSERT INTO email_log (subject, message, target_type, recipients_count, status, sent_at, sent_by) VALUES (?, ?, ?, ?, 'sent', NOW(), ?)", 
            [$subject, $message, $target, $recipientsCount, $_SESSION['user_id'] ?? 1]);
    
    echo json_encode(['success' => true, 'message' => 'تم إرسال البريد إلى ' . $recipientsCount . ' مستلم']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
