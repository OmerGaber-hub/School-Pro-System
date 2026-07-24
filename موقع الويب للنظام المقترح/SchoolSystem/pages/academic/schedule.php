<?php
/**
 * الجدول الدراسي - منظم
 * Schedule - Organized by Class
 */
$pageTitle = 'الجدول الدراسي';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الفصول
$classes = getClasses();
$selectedClass = $_GET['class'] ?? ($classes[0]['id'] ?? null);

// الأيام
$days = [
    0 => 'الأحد',
    1 => 'الإثنين', 
    2 => 'الثلاثاء',
    3 => 'الأربعاء',
    4 => 'الخميس'
];

// جلب الجدول للفصل المحدد
$schedule = [];
if ($selectedClass) {
    $scheduleData = fetchAll("SELECT s.*, sub.subject_name, sub.subject_code, t.full_name as teacher_name
                               FROM schedule s
                               LEFT JOIN subjects sub ON s.subject_id = sub.id
                               LEFT JOIN teachers t ON s.teacher_id = t.id
                               WHERE s.class_id = ?
                               ORDER BY s.day_of_week, s.period_number", [$selectedClass]);
    
    // تنظيم البيانات حسب اليوم والحصة
    foreach ($scheduleData as $item) {
        $schedule[$item['day_of_week']][$item['period_number']] = $item;
    }
}

// أوقات الحصص
$periods = [
    1 => ['start' => '08:00', 'end' => '08:45'],
    2 => ['start' => '08:50', 'end' => '09:35'],
    3 => ['start' => '09:40', 'end' => '10:25'],
    4 => ['start' => '10:45', 'end' => '11:30'],
    5 => ['start' => '11:35', 'end' => '12:20'],
    6 => ['start' => '12:25', 'end' => '13:10']
];
?>

<style>
    .schedule-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .schedule-table {
        width: 100%;
        border-collapse: collapse;
    }
    .schedule-table th, .schedule-table td {
        border: 1px solid var(--border-color);
        padding: 12px;
        text-align: center;
        vertical-align: middle;
    }
    .schedule-table th {
        background: var(--bg-tertiary);
        font-weight: 600;
    }
    .schedule-table th.day-header {
        background: var(--gradient-primary);
        color: white;
    }
    .period-time {
        font-size: 0.75rem;
        color: var(--text-muted);
        display: block;
    }
    .subject-cell {
        background: var(--bg-card);
        min-height: 60px;
    }
    .subject-cell:hover {
        background: var(--bg-glass);
    }
    .subject-name {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 5px;
    }
    .teacher-name {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }
    .empty-cell {
        background: var(--bg-tertiary);
        color: var(--text-muted);
    }
    .break-row td {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning);
        font-weight: 600;
    }
</style>

<div class="schedule-header">
    <div>
        <h2 style="margin: 0;"><i class="fas fa-calendar-alt" style="margin-left: 10px; color: var(--primary);"></i>الجدول الدراسي</h2>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        <label>الفصل:</label>
        <select class="form-control" style="width: 250px;" onchange="location.href='?class='+this.value">
            <?php foreach ($classes as $class): ?>
            <option value="<?php echo $class['id']; ?>" <?php echo $selectedClass == $class['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($class['level_name'] . ' - ' . ($class['section'] ?? 'أ')); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary" data-modal="addScheduleModal">
            <i class="fas fa-plus"></i> إضافة حصة
        </button>
        <button class="btn btn-secondary">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>
</div>

<?php if (empty($classes)): ?>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    لا توجد فصول. يرجى إضافة الفصول أولاً من <a href="/ERD/pages/academic/classes.php">صفحة الفصول</a>.
</div>
<?php elseif (empty($schedule)): ?>
<div class="alert alert-info" style="margin-bottom: 25px;">
    <i class="fas fa-info-circle"></i>
    لا يوجد جدول لهذا الفصل. نفذ ملف <code>database/sample_data.sql</code> لإضافة بيانات تجريبية.
</div>
<?php endif; ?>

<div class="table-container">
    <table class="schedule-table">
        <thead>
            <tr>
                <th style="width: 80px;">الحصة</th>
                <?php foreach ($days as $dayNum => $dayName): ?>
                <th class="day-header"><?php echo $dayName; ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($periods as $periodNum => $time): ?>
            <?php if ($periodNum == 4): // استراحة بعد الحصة 3 ?>
            <tr class="break-row">
                <td colspan="6"><i class="fas fa-coffee" style="margin-left: 8px;"></i>استراحة (10:25 - 10:45)</td>
            </tr>
            <?php endif; ?>
            <tr>
                <th>
                    الحصة <?php echo $periodNum; ?>
                    <span class="period-time"><?php echo $time['start']; ?> - <?php echo $time['end']; ?></span>
                </th>
                <?php foreach ($days as $dayNum => $dayName): ?>
                <td class="<?php echo isset($schedule[$dayNum][$periodNum]) ? 'subject-cell' : 'empty-cell'; ?>">
                    <?php if (isset($schedule[$dayNum][$periodNum])): ?>
                        <?php $item = $schedule[$dayNum][$periodNum]; ?>
                        <div class="subject-name"><?php echo htmlspecialchars($item['subject_name']); ?></div>
                        <div class="teacher-name"><?php echo htmlspecialchars($item['teacher_name'] ?? ''); ?></div>
                    <?php else: ?>
                        <span style="opacity: 0.5;">—</span>
                    <?php endif; ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة حصة -->
<div class="modal-overlay" id="addScheduleModal">
    <div class="modal">
        <div class="modal-header">
            <h3>إضافة حصة للجدول</h3>
            <button class="modal-close"><i class="fas fa-times"></i></button>
        </div>
        <form action="/ERD/api/schedule/add.php" method="POST">
            <input type="hidden" name="class_id" value="<?php echo $selectedClass; ?>">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اليوم</label>
                        <select name="day_of_week" class="form-control" required>
                            <?php foreach ($days as $num => $name): ?>
                            <option value="<?php echo $num; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">الحصة</label>
                        <select name="period_number" class="form-control" required>
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?php echo $i; ?>">الحصة <?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">المادة</label>
                        <select name="subject_id" class="form-control" required>
                            <option value="">اختر المادة</option>
                            <?php 
                            $subjects = fetchAll("SELECT * FROM subjects ORDER BY subject_name");
                            foreach ($subjects as $sub): ?>
                            <option value="<?php echo $sub['id']; ?>"><?php echo htmlspecialchars($sub['subject_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">المعلم</label>
                        <select name="teacher_id" class="form-control" required>
                            <option value="">اختر المعلم</option>
                            <?php 
                            $teachers = fetchAll("SELECT * FROM teachers WHERE status = 'active' ORDER BY full_name");
                            foreach ($teachers as $t): ?>
                            <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary modal-close">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
