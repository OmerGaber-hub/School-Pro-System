<?php
/**
 * إرسال بريد إلكتروني - ديناميكي
 * Email Sending - Dynamic
 */
$pageTitle = 'إرسال بريد إلكتروني';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب الفصول
$classes = fetchAll("SELECT c.id, c.class_name, l.level_name FROM classes c LEFT JOIN levels l ON c.level_id = l.id ORDER BY l.level_order");

// جلب آخر الرسائل المرسلة
$sentEmails = fetchAll("SELECT * FROM email_log ORDER BY sent_at DESC LIMIT 20");
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
    <!-- نموذج الإرسال -->
    <div class="table-container" style="padding: 25px;">
        <h3 style="margin-bottom: 20px;"><i class="fas fa-envelope" style="margin-left: 10px; color: var(--primary);"></i>إرسال بريد إلكتروني</h3>
        <form id="emailForm" onsubmit="sendEmail(event)">
            <div class="form-group">
                <label>إرسال إلى</label>
                <select name="target" id="emailTarget" class="form-control" onchange="toggleTargetOptions()">
                    <option value="all">جميع أولياء الأمور</option>
                    <option value="class">فصل محدد</option>
                    <option value="custom">بريد مخصص</option>
                </select>
            </div>
            <div class="form-group" id="classSelector" style="display: none;">
                <label>اختر الفصل</label>
                <select name="class_id" class="form-control">
                    <option value="">-- اختر --</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['level_name'] ?? $c['class_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" id="customEmail" style="display: none;">
                <label>البريد الإلكتروني</label>
                <textarea name="emails" class="form-control" rows="2" placeholder="أدخل البريد مفصول بفاصلة"></textarea>
            </div>
            <div class="form-group">
                <label class="required">عنوان الرسالة</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="required">نص الرسالة</label>
                <textarea name="message" id="emailMessage" class="form-control" rows="6" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> إرسال
            </button>
        </form>
    </div>
    
    <!-- سجل الرسائل -->
    <div class="table-container">
        <div class="table-header">
            <h3><i class="fas fa-history" style="margin-left: 10px; color: var(--info);"></i>آخر الرسائل المرسلة</h3>
        </div>
        <div style="max-height: 500px; overflow-y: auto;">
            <?php if (count($sentEmails) > 0): ?>
                <?php foreach ($sentEmails as $email): ?>
                <div style="padding: 15px; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <strong><?php echo htmlspecialchars($email['subject'] ?? 'بدون عنوان'); ?></strong>
                        <small style="color: var(--text-muted);"><?php echo date('Y/m/d H:i', strtotime($email['sent_at'])); ?></small>
                    </div>
                    <span class="badge badge-<?php echo $email['status'] == 'sent' ? 'success' : 'warning'; ?>">
                        <?php echo $email['status'] == 'sent' ? 'تم الإرسال' : 'معلق'; ?>
                    </span>
                    <small style="color: var(--text-muted); margin-right: 10px;">المستلمين: <?php echo $email['recipients_count'] ?? 0; ?></small>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 50px; color: var(--text-muted);">
                    <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                    لا توجد رسائل سابقة
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleTargetOptions() {
    const target = document.getElementById('emailTarget').value;
    document.getElementById('classSelector').style.display = target === 'class' ? 'block' : 'none';
    document.getElementById('customEmail').style.display = target === 'custom' ? 'block' : 'none';
}

function sendEmail(e) {
    e.preventDefault();
    const form = document.getElementById('emailForm');
    const formData = new FormData(form);
    
    if (!confirm('هل أنت متأكد من إرسال البريد؟')) return;
    
    fetch('/ERD/api/email/send.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'email.php?success=' + encodeURIComponent(data.message);
            else alert(data.message || 'حدث خطأ');
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
