<?php
/**
 * إدارة جدول الحصص
 * Schedule Management
 */
$pageTitle = 'إدارة جدول الحصص';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الفصول
$classes = getClasses();
$selectedClass = $_GET['class'] ?? ($classes[0]['id'] ?? '');

$days = [
    1 => 'الأحد',
    2 => 'الاثنين',
    3 => 'الثلاثاء',
    4 => 'الأربعاء',
    5 => 'الخميس'
];

$periods = [1, 2, 3, 4, 5, 6, 7];

// جلب الجدول الحالي
$schedule = [];
if ($selectedClass) {
    $rows = fetchAll("SELECT s.*, sub.subject_name 
                      FROM schedule s
                      LEFT JOIN subjects sub ON s.subject_id = sub.id
                      WHERE s.class_id = ?", [$selectedClass]);
    foreach ($rows as $r) {
        $schedule[$r['day_of_week']][$r['period_number']] = $r['subject_name'];
    }
}
?>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-calendar-alt"></i> جدول الحصص</h2>
        <form method="GET" style="display: flex; gap: 10px;">
            <select name="class" class="form-control" onchange="this.form.submit()">
                <?php foreach ($classes as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $selectedClass == $c['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['level_name'] . ' - ' . $c['section']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <table class="data-table" style="text-align: center;">
        <thead>
            <tr>
                <th>اليوم / الحصة</th>
                <?php foreach ($periods as $p): ?>
                <th>الحصة <?php echo $p; ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($days as $dayNum => $dayName): ?>
            <tr>
                <td style="font-weight: bold; background: var(--bg-tertiary);"><?php echo $dayName; ?></td>
                <?php foreach ($periods as $p): 
                    $subject = $schedule[$dayNum][$p] ?? '-';
                ?>
                <td>
                    <div style="padding: 10px; border-radius: 5px; background: <?php echo $subject !== '-' ? 'rgba(102, 126, 234, 0.1)' : 'transparent'; ?>">
                        <?php echo htmlspecialchars($subject); ?>
                    </div>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 20px; text-align: center;">
        <button class="btn btn-primary" onclick="alert('سيتم إضافة خاصية التعديل قريباً')">
            <i class="fas fa-edit"></i> تعديل الجدول
        </button>
        <button class="btn btn-secondary" onclick="window.print()">
            <i class="fas fa-print"></i> طباعة الجدول
        </button>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
