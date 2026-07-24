<?php
/**
 * السنة الدراسية - ديناميكي
 * Academic Year Settings - Dynamic
 */
$pageTitle = 'السنة الدراسية';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب السنوات الدراسية
$academicYears = fetchAll("SELECT * FROM academic_years ORDER BY start_date DESC");

// السنة الحالية
$currentYear = fetchOne("SELECT * FROM academic_years WHERE is_current = 1");
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <!-- إضافة سنة جديدة -->
    <div class="table-container" style="padding: 25px;">
        <h3 style="margin-bottom: 20px;"><i class="fas fa-plus-circle" style="margin-left: 10px; color: var(--primary);"></i>إضافة سنة دراسية</h3>
        <form id="yearForm" onsubmit="saveYear(event)">
            <div class="form-group">
                <label class="required">اسم السنة</label>
                <input type="text" name="year_name" class="form-control" placeholder="مثال: 2025-2026" required>
            </div>
            <div class="form-group">
                <label class="required">تاريخ البداية</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="required">تاريخ النهاية</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_current" value="1"> تعيين كسنة حالية
                </label>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
        </form>
    </div>
    
    <!-- قائمة السنوات -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-calendar-alt" style="margin-left: 10px; color: var(--success);"></i>السنوات الدراسية</h2>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>السنة</th>
                    <th>البداية</th>
                    <th>النهاية</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($academicYears as $y): ?>
                <tr id="year-row-<?php echo $y['id']; ?>">
                    <td><strong><?php echo htmlspecialchars($y['year_name']); ?></strong></td>
                    <td><?php echo $y['start_date']; ?></td>
                    <td><?php echo $y['end_date']; ?></td>
                    <td>
                        <?php if ($y['is_current']): ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> الحالية</span>
                        <?php else: ?>
                        <span class="badge badge-secondary">سابقة</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$y['is_current']): ?>
                        <button class="btn btn-sm btn-primary" onclick="setCurrentYear(<?php echo $y['id']; ?>)">
                            <i class="fas fa-check"></i> تعيين كحالية
                        </button>
                        <?php endif; ?>
                        <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteYear(<?php echo $y['id']; ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($academicYears) == 0): ?>
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد سنوات دراسية</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function saveYear(e) {
    e.preventDefault();
    const form = document.getElementById('yearForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/academic-year/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'academic-year.php?success=' + encodeURIComponent(data.message);
            else alert(data.message);
        });
}

function setCurrentYear(id) {
    fetch('/ERD/api/academic-year/set-current.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}

function deleteYear(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/academic-year/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) document.getElementById('year-row-' + id).remove();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
