<?php
/**
 * API - حفظ الدرجات
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

$classId = $_POST['class_id'] ?? null;
$subjectId = $_POST['subject_id'] ?? null;
$examType = $_POST['exam_type'] ?? 'monthly';
$maxScore = $_POST['max_score'] ?? 100;
$grades = $_POST['grades'] ?? [];

if (!$classId || !$subjectId) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

try {
    // البحث عن اختبار موجود أو إنشاء جديد
    $exam = fetchOne("SELECT id FROM exams WHERE class_id = ? AND subject_id = ? AND exam_type = ?", 
                     [$classId, $subjectId, $examType]);
    
    if (!$exam) {
        // إنشاء اختبار جديد
        execute("INSERT INTO exams (exam_name, exam_type, subject_id, class_id, max_score, exam_date, created_at) 
                 VALUES (?, ?, ?, ?, ?, CURDATE(), NOW())", 
                ["اختبار $examType", $examType, $subjectId, $classId, $maxScore]);
        $examId = lastInsertId();
    } else {
        $examId = $exam['id'];
    }
    
    // حفظ الدرجات
    $saved = 0;
    foreach ($grades as $studentId => $score) {
        if ($score === '' || $score === null) continue;
        
        // التحقق من صحة الدرجة (0-100)
        $numScore = floatval($score);
        if ($numScore < 0) $numScore = 0;
        if ($numScore > $maxScore) $numScore = $maxScore;
        
        // التحقق من وجود درجة سابقة
        $existing = fetchOne("SELECT id FROM grades WHERE student_id = ? AND exam_id = ?", 
                             [$studentId, $examId]);
        
        // حساب التقدير
        $letter = '';
        if ($numScore >= 90) $letter = 'A';
        elseif ($numScore >= 80) $letter = 'B';
        elseif ($numScore >= 70) $letter = 'C';
        elseif ($numScore >= 60) $letter = 'D';
        else $letter = 'F';
        
        if ($existing) {
            execute("UPDATE grades SET score = ?, grade_letter = ? WHERE id = ?", 
                    [$numScore, $letter, $existing['id']]);
        } else {
            execute("INSERT INTO grades (student_id, exam_id, score, grade_letter, entered_by, created_at) 
                     VALUES (?, ?, ?, ?, ?, NOW())", 
                    [$studentId, $examId, $numScore, $letter, $_SESSION['user_id'] ?? 1]);
        }
        $saved++;
    }
    
    echo json_encode([
        'success' => true, 
        'message' => "تم حفظ $saved درجة بنجاح",
        'redirect' => "/ERD/pages/academic/grades.php?class=$classId&subject=$subjectId&exam_type=$examType&success=" . urlencode("تم حفظ الدرجات بنجاح")
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
