<?php
/**
 * النسخ الاحتياطي - ديناميكي
 * Backup Management - Dynamic
 */
$pageTitle = 'النسخ الاحتياطي';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';

// جلب سجل النسخ الاحتياطي
$backups = fetchAll("SELECT * FROM backup_log ORDER BY created_at DESC LIMIT 20");

// حجم قاعدة البيانات
$dbSize = fetchOne("SELECT SUM(data_length + index_length) as size FROM information_schema.tables WHERE table_schema = 'school_management'");
$dbSizeMB = $dbSize ? round($dbSize['size'] / 1024 / 1024, 2) : 0;
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMsg); ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
    <!-- إحصائيات -->
    <div class="stat-card money" style="padding: 25px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div class="stat-icon"><i class="fas fa-database"></i></div>
            <div>
                <div style="font-size: 0.9rem; color: var(--text-secondary);">حجم قاعدة البيانات</div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo $dbSizeMB; ?> MB</div>
            </div>
        </div>
    </div>
    <div class="stat-card students" style="padding: 25px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div class="stat-icon"><i class="fas fa-history"></i></div>
            <div>
                <div style="font-size: 0.9rem; color: var(--text-secondary);">عدد النسخ المحفوظة</div>
                <div style="font-size: 2rem; font-weight: 700;"><?php echo count($backups); ?></div>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <!-- إنشاء نسخة -->
    <div class="table-container" style="padding: 25px;">
        <h3 style="margin-bottom: 20px;"><i class="fas fa-plus-circle" style="margin-left: 10px; color: var(--primary);"></i>إنشاء نسخة احتياطية</h3>
        <p style="color: var(--text-secondary); margin-bottom: 20px;">
            سيتم إنشاء نسخة احتياطية كاملة من قاعدة البيانات
        </p>
        <button class="btn btn-primary btn-lg" onclick="createBackup()" style="width: 100%;">
            <i class="fas fa-download"></i> إنشاء نسخة الآن
        </button>
        
        <hr style="margin: 25px 0; border-color: var(--border-color);">
        
        <h4 style="margin-bottom: 15px;">استعادة من ملف</h4>
        <form id="restoreForm" onsubmit="restoreBackup(event)">
            <div class="form-group">
                <input type="file" name="backup_file" class="form-control" accept=".sql,.zip" required>
            </div>
            <button type="submit" class="btn btn-warning" style="width: 100%;">
                <i class="fas fa-upload"></i> استعادة
            </button>
        </form>
    </div>
    
    <!-- سجل النسخ -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-history" style="margin-left: 10px; color: var(--info);"></i>سجل النسخ الاحتياطية</h2>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>الحجم</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($backups as $b): ?>
                <tr>
                    <td><?php echo date('Y/m/d H:i', strtotime($b['created_at'])); ?></td>
                    <td><?php echo $b['file_size'] ?? '-'; ?></td>
                    <td>
                        <span class="badge badge-<?php echo $b['status'] == 'success' ? 'success' : 'danger'; ?>">
                            <?php echo $b['status'] == 'success' ? 'ناجح' : 'فشل'; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['file_path']): ?>
                        <a href="/ERD/<?php echo $b['file_path']; ?>" class="btn btn-sm btn-secondary" download>
                            <i class="fas fa-download"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($backups) == 0): ?>
                <tr><td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد نسخ احتياطية</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function createBackup() {
    if (!confirm('هل تريد إنشاء نسخة احتياطية الآن؟')) return;
    
    fetch('/ERD/api/backup/create.php')
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'backup.php?success=' + encodeURIComponent(data.message);
            else alert(data.message || 'حدث خطأ');
        });
}

function restoreBackup(e) {
    e.preventDefault();
    if (!confirm('تحذير: سيتم استبدال جميع البيانات الحالية. هل أنت متأكد؟')) return;
    
    const form = document.getElementById('restoreForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/backup/restore.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'backup.php?success=' + encodeURIComponent(data.message);
            else alert(data.message || 'حدث خطأ');
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
