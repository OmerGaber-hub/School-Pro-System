<?php
/**
 * بطاقة درجات الطالب - للطباعة
 * Student Grade Report Card - Print Version
 */
require_once '../config/database.php';

$studentId = $_GET['id'] ?? null;
if (!$studentId) {
    die('معرف الطالب مطلوب');
}

// جلب بيانات الطالب
$student = getStudentById($studentId);
if (!$student) {
    die('الطالب غير موجود');
}

// جلب الدرجات
$grades = fetchAll("SELECT g.*, e.exam_name, e.exam_type, e.max_score, s.subject_name
                    FROM grades g
                    LEFT JOIN exams e ON g.exam_id = e.id
                    LEFT JOIN subjects s ON e.subject_id = s.id
                    WHERE g.student_id = ?
                    ORDER BY s.subject_name, e.exam_type", [$studentId]);

// تجميع الدرجات حسب المادة
$subjectGrades = [];
foreach ($grades as $g) {
    $subjectName = $g['subject_name'] ?? 'غير محدد';
    if (!isset($subjectGrades[$subjectName])) {
        $subjectGrades[$subjectName] = [];
    }
    $subjectGrades[$subjectName][] = $g;
}

$examTypeLabels = [
    'monthly' => 'شهري',
    'midterm' => 'نصف الفصل',
    'final' => 'نهائي',
    'quiz' => 'قصير'
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بطاقة درجات - <?php echo htmlspecialchars($student['full_name']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
            background: white;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px double #333;
        }
        .header h1 { font-size: 24pt; margin-bottom: 5px; }
        .header h2 { font-size: 16pt; color: #666; font-weight: normal; }
        .school-name { font-size: 20pt; font-weight: bold; color: #2563eb; }
        
        .student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .student-info div { flex: 1; }
        .student-info label { font-weight: bold; color: #666; }
        .student-info span { display: block; font-size: 14pt; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: center;
        }
        th {
            background: #2563eb;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) { background: #f8f9fa; }
        .subject-name { 
            background: #e2e8f0; 
            font-weight: bold; 
            text-align: right;
        }
        .pass { color: #16a34a; font-weight: bold; }
        .fail { color: #dc2626; font-weight: bold; }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f0f9ff;
            border: 2px solid #2563eb;
            border-radius: 10px;
        }
        .summary h3 { margin-bottom: 15px; color: #2563eb; }
        .summary-grid { display: flex; justify-content: space-around; }
        .summary-item { text-align: center; }
        .summary-item .value { font-size: 24pt; font-weight: bold; color: #2563eb; }
        .summary-item .label { color: #666; }
        
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .signature { text-align: center; width: 200px; }
        .signature-line { border-top: 1px solid #333; margin-top: 50px; padding-top: 5px; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
        }
        .print-btn:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ طباعة</button>
    
    <div class="header">
        <div class="school-name">مدرسة مكة الأهلية</div>
        <h1>بطاقة الدرجات</h1>
        <h2>العام الدراسي <?php echo date('Y'); ?> - <?php echo date('Y') + 1; ?></h2>
    </div>
    
    <div class="student-info">
        <div>
            <label>اسم الطالب:</label>
            <span><?php echo htmlspecialchars($student['full_name']); ?></span>
        </div>
        <div>
            <label>كود الطالب:</label>
            <span><?php echo htmlspecialchars($student['student_code']); ?></span>
        </div>
        <div>
            <label>الصف:</label>
            <span><?php echo htmlspecialchars($student['level_name'] ?? ''); ?></span>
        </div>
        <div>
            <label>الفصل:</label>
            <span><?php echo htmlspecialchars($student['section'] ?? 'أ'); ?></span>
        </div>
    </div>
    
    <?php if (count($subjectGrades) > 0): ?>
    <table>
        <thead>
            <tr>
                <th style="width: 25%;">المادة</th>
                <th>نوع الاختبار</th>
                <th>الدرجة</th>
                <th>من</th>
                <th>التقدير</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalScore = 0;
            $totalMax = 0;
            $examCount = 0;
            
            foreach ($subjectGrades as $subject => $sGrades): 
            ?>
                <?php foreach ($sGrades as $index => $g): 
                    $totalScore += $g['score'] ?? 0;
                    $totalMax += $g['max_score'] ?? 100;
                    $examCount++;
                    $isPassing = ($g['score'] ?? 0) >= 50;
                ?>
                <tr>
                    <?php if ($index == 0): ?>
                    <td class="subject-name" rowspan="<?php echo count($sGrades); ?>"><?php echo htmlspecialchars($subject); ?></td>
                    <?php endif; ?>
                    <td><?php echo $examTypeLabels[$g['exam_type']] ?? $g['exam_type']; ?></td>
                    <td style="font-weight: bold; font-size: 14pt;"><?php echo $g['score'] ?? '-'; ?></td>
                    <td><?php echo $g['max_score'] ?? 100; ?></td>
                    <td><?php echo $g['grade_letter'] ?? '-'; ?></td>
                    <td class="<?php echo $isPassing ? 'pass' : 'fail'; ?>">
                        <?php echo $isPassing ? 'ناجح' : 'راسب'; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <h3>ملخص الأداء</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="value"><?php echo $examCount; ?></div>
                <div class="label">عدد الاختبارات</div>
            </div>
            <div class="summary-item">
                <div class="value"><?php echo number_format($totalScore); ?></div>
                <div class="label">مجموع الدرجات</div>
            </div>
            <div class="summary-item">
                <div class="value"><?php echo $totalMax > 0 ? number_format(($totalScore / $totalMax) * 100, 1) : 0; ?>%</div>
                <div class="label">النسبة المئوية</div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <p style="text-align: center; padding: 50px; color: #666;">لا توجد درجات مسجلة لهذا الطالب</p>
    <?php endif; ?>
    
    <div class="footer">
        <div class="signature">
            <div class="signature-line">مدير المدرسة</div>
        </div>
        <div style="text-align: center;">
            <p>تاريخ الطباعة: <?php echo date('Y/m/d'); ?></p>
        </div>
        <div class="signature">
            <div class="signature-line">ولي الأمر</div>
        </div>
    </div>
</body>
</html>
