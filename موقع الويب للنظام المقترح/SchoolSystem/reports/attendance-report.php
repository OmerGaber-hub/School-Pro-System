<?php
/**
 * كشف حضور الطلاب - للطباعة
 * Student Attendance Report - Print Version
 */
require_once '../config/database.php';

$classId = $_GET['class'] ?? null;
$month = $_GET['month'] ?? date('Y-m');

if (!$classId) {
    die('معرف الفصل مطلوب');
}

// جلب بيانات الفصل
$class = fetchOne("SELECT c.*, l.level_name FROM classes c 
                   LEFT JOIN levels l ON c.level_id = l.id 
                   WHERE c.id = ?", [$classId]);

if (!$class) {
    die('الفصل غير موجود');
}

// جلب الطلاب
$students = fetchAll("SELECT id, student_code, full_name FROM students 
                      WHERE class_id = ? AND status = 'active' 
                      ORDER BY full_name", [$classId]);

// جلب أيام الشهر
$startDate = $month . '-01';
$endDate = date('Y-m-t', strtotime($startDate));
$daysInMonth = date('t', strtotime($startDate));

// جلب الحضور
$attendance = [];
$attendanceData = fetchAll("SELECT student_id, attendance_date, status 
                            FROM student_attendance 
                            WHERE class_id = ? AND attendance_date BETWEEN ? AND ?",
                           [$classId, $startDate, $endDate]);

foreach ($attendanceData as $a) {
    $day = date('j', strtotime($a['attendance_date']));
    $attendance[$a['student_id']][$day] = $a['status'];
}

$statusSymbols = [
    'present' => '✓',
    'absent' => '✗',
    'late' => 'م',
    'excused' => 'ع'
];

$monthNames = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
    5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
    9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];
$currentMonth = intval(date('m', strtotime($month)));
$currentYear = date('Y', strtotime($month));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كشف حضور - <?php echo htmlspecialchars($class['level_name']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            font-size: 10pt;
            background: white;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .school-name { font-size: 18pt; font-weight: bold; color: #2563eb; }
        .report-title { font-size: 14pt; margin: 10px 0; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .info-item { background: #f8f9fa; padding: 8px 15px; border-radius: 5px; }
        
        table { width: 100%; border-collapse: collapse; font-size: 9pt; }
        th, td { border: 1px solid #333; padding: 4px 2px; text-align: center; }
        th { background: #2563eb; color: white; }
        .student-name { text-align: right; padding-right: 10px !important; white-space: nowrap; }
        .day-header { width: 22px; }
        .present { color: #16a34a; }
        .absent { color: #dc2626; }
        .late { color: #f59e0b; }
        
        .legend {
            margin-top: 15px;
            display: flex;
            gap: 20px;
            font-size: 10pt;
        }
        .legend span { margin-left: 5px; }
        
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        .signature { text-align: center; }
        .signature-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 5px; width: 150px; }
        
        @media print {
            body { padding: 5px; }
            .no-print { display: none; }
        }
        .print-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            padding: 8px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ طباعة</button>
    
    <div class="header">
        <div class="school-name">مدرسة مكة الأهلية</div>
        <div class="report-title">كشف الحضور والغياب</div>
    </div>
    
    <div class="info-row">
        <div class="info-item"><strong>الصف:</strong> <?php echo htmlspecialchars($class['level_name']); ?></div>
        <div class="info-item"><strong>الشُعبة:</strong> <?php echo $class['section'] ?? 'أ'; ?></div>
        <div class="info-item"><strong>الشهر:</strong> <?php echo $monthNames[$currentMonth] . ' ' . $currentYear; ?></div>
        <div class="info-item"><strong>عدد الطلاب:</strong> <?php echo count($students); ?></div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th style="width: 150px;">اسم الطالب</th>
                <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                <th class="day-header"><?php echo $d; ?></th>
                <?php endfor; ?>
                <th style="width: 40px;">ح</th>
                <th style="width: 40px;">غ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $student): 
                $presentCount = 0;
                $absentCount = 0;
            ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td class="student-name"><?php echo htmlspecialchars($student['full_name']); ?></td>
                <?php for ($d = 1; $d <= $daysInMonth; $d++): 
                    $status = $attendance[$student['id']][$d] ?? '';
                    $symbol = $statusSymbols[$status] ?? '';
                    $class = $status ?: '';
                    if ($status == 'present') $presentCount++;
                    if ($status == 'absent') $absentCount++;
                ?>
                <td class="<?php echo $class; ?>"><?php echo $symbol; ?></td>
                <?php endfor; ?>
                <td class="present"><?php echo $presentCount; ?></td>
                <td class="absent"><?php echo $absentCount; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="legend">
        <div><span class="present">✓</span> حاضر</div>
        <div><span class="absent">✗</span> غائب</div>
        <div><span class="late">م</span> متأخر</div>
        <div>ع = عذر</div>
    </div>
    
    <div class="footer">
        <div class="signature">
            <div class="signature-line">معلم الفصل</div>
        </div>
        <div style="text-align: center; font-size: 9pt; color: #666;">
            تاريخ الطباعة: <?php echo date('Y/m/d'); ?>
        </div>
        <div class="signature">
            <div class="signature-line">مدير المدرسة</div>
        </div>
    </div>
</body>
</html>
