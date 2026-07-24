<?php
/**
 * شهادة الطالب - للطباعة
 * Student Certificate - Print Version
 */
require_once '../../config/database.php';

$studentId = $_GET['id'] ?? null;
if (!$studentId) die('رقم الطالب غير موجود');

// جلب بيانات الطالب
$student = fetchOne("SELECT s.*, c.class_name, l.level_name 
                     FROM students s 
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN levels l ON c.level_id = l.id
                     WHERE s.id = ?", [$studentId]);

if (!$student) die('الطالب غير موجود');

// جلب الدرجات
$grades = fetchAll("SELECT g.score, s.subject_name, s.max_score, e.exam_type 
                    FROM grades g
                    JOIN exams e ON g.exam_id = e.id
                    JOIN subjects s ON e.subject_id = s.id
                    WHERE g.student_id = ? AND e.exam_type = 'final'", [$studentId]);

$totalScore = 0;
$totalMax = 0;
foreach ($grades as $g) {
    $totalScore += $g['score'];
    $totalMax += $g['max_score'];
}
$percentage = $totalMax > 0 ? ($totalScore / $totalMax) * 100 : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شهادة الطالب: <?php echo htmlspecialchars($student['full_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #fff; color: #000; padding: 20px; }
        .certificate-container {
            border: 10px double #1a1a2e;
            padding: 40px;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .school-name { font-size: 2.5rem; color: #1a1a2e; margin-bottom: 10px; }
        .cert-title { font-size: 2rem; color: #d97706; margin: 20px 0; }
        .student-info { margin-bottom: 30px; font-size: 1.2rem; }
        .grades-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .grades-table th, .grades-table td { border: 1px solid #000; padding: 10px; text-align: center; }
        .grades-table th { background: #f3f4f6; }
        .footer { display: flex; justify-content: space-between; margin-top: 50px; }
        .signature { text-align: center; }
        .signature-line { border-top: 1px solid #000; width: 200px; margin-top: 50px; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .certificate-container { border: 5px double #000; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #667eea; color: white; border: none; border-radius: 5px;">
            🖨️ طباعة الشهادة
        </button>
    </div>

    <div class="certificate-container">
        <div class="header">
            <div class="school-name">مدرسة مكة الأهلية</div>
            <div>وزارة التربية والتعليم</div>
        </div>
        
        <div style="text-align: center;">
            <div class="cert-title">شهادة تحصيل دراسي</div>
            <p>تشهد إدارة المدرسة بأن الطالب/ة:</p>
            <h2 style="font-size: 2.2rem; margin: 10px 0;"><?php echo htmlspecialchars($student['full_name']); ?></h2>
            <div class="student-info">
                المقيد بـ: <strong><?php echo htmlspecialchars($student['level_name'] ?? ''); ?></strong> 
                - الشعبة: <strong><?php echo htmlspecialchars($student['section'] ?? ''); ?></strong>
            </div>
            <p>قد اجتاز اختبارات نهاية العام الدراسي بنجاح.</p>
        </div>

        <table class="grades-table">
            <thead>
                <tr>
                    <th>المادة</th>
                    <th>الدرجة العظمى</th>
                    <th>الدرجة المستحقة</th>
                    <th>التقدير</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grades as $g): 
                    $gradeLetter = 'F';
                    if ($g['score'] >= 90) $gradeLetter = 'ممتاز';
                    elseif ($g['score'] >= 80) $gradeLetter = 'جيد جداً';
                    elseif ($g['score'] >= 70) $gradeLetter = 'جيد';
                    elseif ($g['score'] >= 60) $gradeLetter = 'مقبول';
                    else $gradeLetter = 'ضعيف';
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($g['subject_name']); ?></td>
                    <td><?php echo $g['max_score']; ?></td>
                    <td><?php echo $g['score']; ?></td>
                    <td><?php echo $gradeLetter; ?></td>
                </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold; background: #f9fafb;">
                    <td colspan="2">المجموع الكلي</td>
                    <td><?php echo $totalScore; ?> / <?php echo $totalMax; ?></td>
                    <td><?php echo number_format($percentage, 2); ?>%</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <div class="signature">
                <div>مربى الفصل</div>
                <div class="signature-line"></div>
            </div>
            <div class="signature">
                <div>الختم</div>
                <div style="width: 100px; height: 100px; border: 2px dashed #ccc; border-radius: 50%; margin: 10px auto;"></div>
            </div>
            <div class="signature">
                <div>مدير المدرسة</div>
                <div class="signature-line"></div>
            </div>
        </div>
    </div>
</body>
</html>
