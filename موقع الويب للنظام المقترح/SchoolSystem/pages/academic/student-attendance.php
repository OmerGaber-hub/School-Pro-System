<?php
/**
 * حضور وغياب الطلاب - منظم
 * Student Attendance - Organized by Class
 */
$pageTitle = 'حضور وغياب الطلاب';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الفصول
$classes = getClasses();
$selectedClass = $_GET['class'] ?? ($classes[0]['id'] ?? null);
$selectedDate = $_GET['date'] ?? date('Y-m-d');

// جلب طلاب الفصل المحدد
$students = [];
if ($selectedClass) {
    $students = fetchAll("SELECT s.*, 
                          (SELECT status FROM student_attendance WHERE student_id = s.id AND attendance_date = ?) as today_status
                          FROM students s 
                          WHERE s.class_id = ? AND s.status = 'active'
                          ORDER BY s.full_name", [$selectedDate, $selectedClass]);
}

// جلب الفصل المحدد
$classInfo = $selectedClass ? fetchOne("SELECT c.*, l.level_name FROM classes c 
                                         LEFT JOIN levels l ON c.level_id = l.id 
                                         WHERE c.id = ?", [$selectedClass]) : null;

// إحصائيات اليوم
$attendanceStats = [
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0,
    'not_recorded' => 0
];

foreach ($students as $s) {
    if ($s['today_status']) {
        $attendanceStats[$s['today_status']]++;
    } else {
        $attendanceStats['not_recorded']++;
    }
}

$statusLabels = [
    'present' => ['label' => 'حاضر', 'class' => 'success', 'icon' => 'check-circle'],
    'absent' => ['label' => 'غائب', 'class' => 'danger', 'icon' => 'times-circle'],
    'late' => ['label' => 'متأخر', 'class' => 'warning', 'icon' => 'clock'],
    'excused' => ['label' => 'مستأذن', 'class' => 'info', 'icon' => 'info-circle']
];
?>

<style>
    .attendance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .stats-row {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    .stat-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
    }
    .stat-badge i {
        font-size: 1.2rem;
    }
    .stat-badge.present { border-color: var(--success); color: var(--success); }
    .stat-badge.absent { border-color: var(--danger); color: var(--danger); }
    .stat-badge.late { border-color: var(--warning); color: var(--warning); }
    .stat-badge.excused { border-color: var(--info); color: var(--info); }
    .attendance-btn {
        border: none;
        padding: 8px 15px;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        margin: 2px;
    }
    .attendance-btn.present { background: rgba(16, 185, 129, 0.2); color: var(--success); }
    .attendance-btn.present:hover, .attendance-btn.present.active { background: var(--success); color: white; }
    .attendance-btn.absent { background: rgba(239, 68, 68, 0.2); color: var(--danger); }
    .attendance-btn.absent:hover, .attendance-btn.absent.active { background: var(--danger); color: white; }
    .attendance-btn.late { background: rgba(245, 158, 11, 0.2); color: var(--warning); }
    .attendance-btn.late:hover, .attendance-btn.late.active { background: var(--warning); color: white; }
    .attendance-btn.excused { background: rgba(59, 130, 246, 0.2); color: var(--info); }
    .attendance-btn.excused:hover, .attendance-btn.excused.active { background: var(--info); color: white; }
</style>

<div class="attendance-header">
    <div>
        <h2 style="margin: 0;"><i class="fas fa-clipboard-check" style="margin-left: 10px; color: var(--primary);"></i>حضور وغياب الطلاب</h2>
        <?php if ($classInfo): ?>
        <p style="margin: 5px 0 0; color: var(--text-secondary);">
            <?php echo htmlspecialchars($classInfo['level_name'] . ' - شُعبة ' . ($classInfo['section'] ?? 'أ')); ?>
        </p>
        <?php endif; ?>
    </div>
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <select class="form-control" style="width: 250px;" onchange="updateAttendance()">
            <?php foreach ($classes as $class): ?>
            <option value="<?php echo $class['id']; ?>" <?php echo $selectedClass == $class['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($class['level_name'] . ' - ' . ($class['section'] ?? 'أ')); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="date" class="form-control" value="<?php echo $selectedDate; ?>" 
               style="width: 180px;" onchange="updateAttendance()" id="attendanceDate">
        <button class="btn btn-success" onclick="saveAllAttendance()">
            <i class="fas fa-save"></i> حفظ الحضور
        </button>
    </div>
</div>

<!-- إحصائيات -->
<div class="stats-row">
    <div class="stat-badge present">
        <i class="fas fa-check-circle"></i>
        <span>حاضر: <strong><?php echo $attendanceStats['present']; ?></strong></span>
    </div>
    <div class="stat-badge absent">
        <i class="fas fa-times-circle"></i>
        <span>غائب: <strong><?php echo $attendanceStats['absent']; ?></strong></span>
    </div>
    <div class="stat-badge late">
        <i class="fas fa-clock"></i>
        <span>متأخر: <strong><?php echo $attendanceStats['late']; ?></strong></span>
    </div>
    <div class="stat-badge excused">
        <i class="fas fa-info-circle"></i>
        <span>مستأذن: <strong><?php echo $attendanceStats['excused']; ?></strong></span>
    </div>
    <?php if ($attendanceStats['not_recorded'] > 0): ?>
    <div class="stat-badge" style="border-color: var(--text-muted); color: var(--text-muted);">
        <i class="fas fa-question-circle"></i>
        <span>غير مسجل: <strong><?php echo $attendanceStats['not_recorded']; ?></strong></span>
    </div>
    <?php endif; ?>
</div>

<!-- إجراءات سريعة -->
<div style="margin-bottom: 20px; display: flex; gap: 10px;">
    <button class="btn btn-secondary btn-sm" onclick="markAll('present')">
        <i class="fas fa-check-double"></i> تحضير الكل
    </button>
    <button class="btn btn-secondary btn-sm" onclick="markAll('absent')">
        <i class="fas fa-times"></i> تغييب الكل
    </button>
</div>

<?php if (empty($students)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    لا يوجد طلاب في هذا الفصل أو لم يتم اختيار فصل.
</div>
<?php else: ?>
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>اسم الطالب</th>
                <th style="width: 400px;">الحالة</th>
                <th style="width: 100px;">ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $student): ?>
            <tr data-student="<?php echo $student['id']; ?>">
                <td><?php echo $index + 1; ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['full_name']); ?>&background=667eea&color=fff" 
                             style="width: 35px; height: 35px; border-radius: 50%;">
                        <a href="student-profile.php?id=<?php echo $student['id']; ?>" style="color: var(--primary);">
                            <?php echo htmlspecialchars($student['full_name']); ?>
                        </a>
                    </div>
                </td>
                <td>
                    <div style="display: flex; flex-wrap: wrap;">
                        <?php foreach ($statusLabels as $status => $info): ?>
                        <button type="button" 
                                class="attendance-btn <?php echo $status; ?> <?php echo $student['today_status'] === $status ? 'active' : ''; ?>"
                                onclick="setAttendance(<?php echo $student['id']; ?>, '<?php echo $status; ?>', this)">
                            <i class="fas fa-<?php echo $info['icon']; ?>"></i>
                            <?php echo $info['label']; ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </td>
                <td>
                    <button class="btn-icon sm btn-secondary" title="ملاحظة">
                        <i class="fas fa-comment"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<script>
let attendanceData = {};

function setAttendance(studentId, status, btn) {
    // تحديث UI
    const row = btn.closest('tr');
    row.querySelectorAll('.attendance-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    
    // تخزين البيانات
    attendanceData[studentId] = status;
}

function markAll(status) {
    document.querySelectorAll('.attendance-btn.' + status).forEach(btn => {
        btn.click();
    });
}

function updateAttendance() {
    const classId = document.querySelector('select').value;
    const date = document.getElementById('attendanceDate').value;
    location.href = '?class=' + classId + '&date=' + date;
}

function saveAllAttendance() {
    const classId = <?php echo $selectedClass ?? 0; ?>;
    const date = '<?php echo $selectedDate; ?>';
    
    fetch('/ERD/api/attendance/save.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            class_id: classId,
            date: date,
            attendance: attendanceData
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('تم حفظ الحضور بنجاح');
            location.reload();
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(() => alert('حدث خطأ في الاتصال'));
}
</script>

<?php require_once '../../includes/footer.php'; ?>
