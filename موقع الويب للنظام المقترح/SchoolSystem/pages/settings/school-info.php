<?php
/**
 * بيانات المدرسة - ديناميكي
 * School Info - Dynamic
 */
$pageTitle = 'بيانات المدرسة';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب بيانات المدرسة
$schoolInfo = fetchOne("SELECT * FROM school_settings WHERE id = 1");
if (!$schoolInfo) {
    $schoolInfo = [
        'school_name' => 'مدرسة مكة الأهلية',
        'school_name_en' => 'Makkah Private School',
        'address' => 'صنعاء - اليمن',
        'phone' => '01234567',
        'email' => 'info@makkahschool.com',
        'website' => 'www.makkahschool.com',
        'principal_name' => '',
        'established_year' => '2010'
    ];
}
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div class="table-container" style="max-width: 800px;">
    <div class="table-header">
        <h2><i class="fas fa-school" style="margin-left: 10px; color: var(--primary);"></i>بيانات المدرسة</h2>
    </div>
    <form id="schoolForm" style="padding: 25px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="required">اسم المدرسة (عربي)</label>
                <input type="text" name="school_name" class="form-control" value="<?php echo htmlspecialchars($schoolInfo['school_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>اسم المدرسة (إنجليزي)</label>
                <input type="text" name="school_name_en" class="form-control" dir="ltr" value="<?php echo htmlspecialchars($schoolInfo['school_name_en'] ?? ''); ?>">
            </div>
            <div class="form-group" style="grid-column: span 2;">
                <label>العنوان</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($schoolInfo['address'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone" class="form-control" dir="ltr" value="<?php echo htmlspecialchars($schoolInfo['phone'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" dir="ltr" value="<?php echo htmlspecialchars($schoolInfo['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>الموقع الإلكتروني</label>
                <input type="text" name="website" class="form-control" dir="ltr" value="<?php echo htmlspecialchars($schoolInfo['website'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>سنة التأسيس</label>
                <input type="text" name="established_year" class="form-control" value="<?php echo htmlspecialchars($schoolInfo['established_year'] ?? ''); ?>">
            </div>
            <div class="form-group" style="grid-column: span 2;">
                <label>اسم مدير المدرسة</label>
                <input type="text" name="principal_name" class="form-control" value="<?php echo htmlspecialchars($schoolInfo['principal_name'] ?? ''); ?>">
            </div>
        </div>
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التغييرات</button>
        </div>
    </form>
</div>

<script>
document.getElementById('schoolForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('/ERD/api/settings/save-school.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'school-info.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
});
</script>

<?php require_once '../../includes/footer.php'; ?>
