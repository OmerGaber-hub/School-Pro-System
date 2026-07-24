<?php
/**
 * جدول الاختبارات
 * Exams Schedule
 */
$pageTitle = 'جدول الاختبارات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$exams = fetchAll("SELECT e.*, s.subject_name, c.level_id, l.level_name 
                   FROM exams e
                   LEFT JOIN subjects s ON e.subject_id = s.id
                   LEFT JOIN classes c ON e.class_id = c.id
                   LEFT JOIN levels l ON c.level_id = l.id
                   ORDER BY e.exam_date DESC");
?>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-clock"></i> جدول الاختبارات</h2>
        <button class="btn btn-primary"><i class="fas fa-plus"></i> جدولة اختبار</button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>اسم الاختبار</th>
                <th>المادة</th>
                <th>الصف</th>
                <th>التاريخ</th>
                <th>الدرجة العظمى</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($exams as $e): 
                $isUpcoming = strtotime($e['exam_date']) >= strtotime(date('Y-m-d'));
            ?>
            <tr>
                <td><?php echo htmlspecialchars($e['exam_name']); ?></td>
                <td><?php echo htmlspecialchars($e['subject_name']); ?></td>
                <td><?php echo htmlspecialchars($e['level_name'] ?? 'عام'); ?></td>
                <td><?php echo $e['exam_date']; ?></td>
                <td><?php echo $e['max_score']; ?></td>
                <td>
                    <span class="badge badge-<?php echo $isUpcoming ? 'info' : 'secondary'; ?>">
                        <?php echo $isUpcoming ? 'قادم' : 'تم'; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if (count($exams) == 0): ?>
    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
        <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 10px;"></i>
        <p>لا توجد اختبارات مجدولة</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>
