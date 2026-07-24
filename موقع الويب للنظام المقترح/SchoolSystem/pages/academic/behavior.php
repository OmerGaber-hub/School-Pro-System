<?php
/**
 * السلوك والانضباط - ديناميكي
 * Behavior Management - Dynamic
 */
$pageTitle = 'السلوك والانضباط';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب سجلات السلوك
$behaviors = fetchAll("SELECT b.*, s.full_name as student_name, s.student_code, c.class_name, l.level_name
                       FROM student_behavior b
                       LEFT JOIN students s ON b.student_id = s.id
                       LEFT JOIN classes c ON s.class_id = c.id
                       LEFT JOIN levels l ON c.level_id = l.id
                       ORDER BY b.created_at DESC LIMIT 50");

// جلب الطلاب والفصول للنموذج
$students = fetchAll("SELECT s.id, s.full_name, s.student_code, l.level_name 
                      FROM students s 
                      LEFT JOIN classes c ON s.class_id = c.id 
                      LEFT JOIN levels l ON c.level_id = l.id 
                      WHERE s.status = 'active' ORDER BY s.full_name LIMIT 500");

$behaviorTypes = [
    'positive' => ['label' => 'إيجابي', 'class' => 'success', 'icon' => 'star'],
    'negative' => ['label' => 'سلبي', 'class' => 'danger', 'icon' => 'exclamation-triangle'],
    'note' => ['label' => 'ملاحظة', 'class' => 'info', 'icon' => 'info-circle']
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('behaviorModal')">
        <i class="fas fa-plus"></i> إضافة سجل سلوك
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-user-check" style="margin-left: 10px; color: var(--warning);"></i>سجلات السلوك</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>الطالب</th>
                <th>الصف</th>
                <th>النوع</th>
                <th>الوصف</th>
                <th>النقاط</th>
                <th style="width: 80px;">إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($behaviors as $b): 
                $type = $behaviorTypes[$b['behavior_type']] ?? $behaviorTypes['note'];
            ?>
            <tr id="beh-row-<?php echo $b['id']; ?>">
                <td><?php echo date('Y/m/d', strtotime($b['created_at'])); ?></td>
                <td>
                    <a href="/ERD/pages/academic/student-profile.php?id=<?php echo $b['student_id']; ?>" style="color: var(--primary);">
                        <?php echo htmlspecialchars($b['student_name'] ?? ''); ?>
                    </a>
                </td>
                <td><?php echo htmlspecialchars($b['level_name'] ?? ''); ?></td>
                <td>
                    <span class="badge badge-<?php echo $type['class']; ?>">
                        <i class="fas fa-<?php echo $type['icon']; ?>" style="margin-left: 5px;"></i>
                        <?php echo $type['label']; ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars($b['description'] ?? ''); ?></td>
                <td style="font-weight: bold; color: <?php echo $b['points'] >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
                    <?php echo ($b['points'] > 0 ? '+' : '') . $b['points']; ?>
                </td>
                <td>
                    <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteBehavior(<?php echo $b['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($behaviors) == 0): ?>
            <tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-clipboard-check" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5; display: block;"></i>
                لا توجد سجلات سلوك
            </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة سلوك -->
<div class="modal-overlay" id="behaviorModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-check" style="margin-left: 10px; color: var(--warning);"></i>إضافة سجل سلوك</h3>
            <button class="modal-close" onclick="closeModal('behaviorModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="behaviorForm" onsubmit="saveBehavior(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الطالب</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">-- اختر الطالب --</option>
                        <?php foreach ($students as $s): ?>
                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['full_name'] . ' (' . ($s['level_name'] ?? '') . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>نوع السلوك</label>
                    <select name="behavior_type" class="form-control">
                        <option value="positive">إيجابي (مكافأة)</option>
                        <option value="negative">سلبي (مخالفة)</option>
                        <option value="note">ملاحظة</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>النقاط</label>
                    <input type="number" name="points" class="form-control" value="0">
                    <small style="color: var(--text-muted);">رقم موجب للإيجابي وسالب للسلبي</small>
                </div>
                <div class="form-group">
                    <label class="required">الوصف</label>
                    <textarea name="description" class="form-control" rows="3" required placeholder="وصف السلوك..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('behaviorModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveBehavior(e) {
    e.preventDefault();
    const form = document.getElementById('behaviorForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/behavior/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'behavior.php?success=' + encodeURIComponent(data.message);
            } else { alert(data.message); }
        });
}

function deleteBehavior(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/behavior/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) document.getElementById('beh-row-' + id).remove();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
