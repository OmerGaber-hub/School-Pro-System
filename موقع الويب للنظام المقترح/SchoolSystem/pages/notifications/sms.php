<?php
/**
 * إرسال رسائل SMS - ديناميكي
 * SMS Messaging - Dynamic
 */
$pageTitle = 'إرسال رسائل SMS';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب الفصول
$classes = fetchAll("SELECT c.id, c.class_name, l.level_name FROM classes c LEFT JOIN levels l ON c.level_id = l.id ORDER BY l.level_order");

// جلب آخر الرسائل المرسلة
$sentMessages = fetchAll("SELECT * FROM sms_log ORDER BY sent_at DESC LIMIT 20");
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
    <!-- نموذج الإرسال -->
    <div class="table-container" style="padding: 25px;">
        <h3 style="margin-bottom: 20px;"><i class="fas fa-sms" style="margin-left: 10px; color: var(--primary);"></i>إرسال رسالة SMS</h3>
        <form id="smsForm" onsubmit="sendSMS(event)">
            <div class="form-group">
                <label>إرسال إلى</label>
                <select name="target" id="smsTarget" class="form-control" onchange="toggleTargetOptions()">
                    <option value="all">جميع أولياء الأمور</option>
                    <option value="class">فصل محدد</option>
                    <option value="custom">أرقام مخصصة</option>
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
            <div class="form-group" id="customNumbers" style="display: none;">
                <label>أرقام الهواتف</label>
                <textarea name="phones" class="form-control" rows="3" placeholder="أدخل الأرقام مفصولة بفاصلة"></textarea>
            </div>
            <div class="form-group">
                <label class="required">نص الرسالة</label>
                <textarea name="message" id="smsMessage" class="form-control" rows="4" required maxlength="160" placeholder="أدخل نص الرسالة..."></textarea>
                <small style="color: var(--text-muted);"><span id="charCount">0</span>/160 حرف</small>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> إرسال الرسالة
            </button>
        </form>
    </div>
    
    <!-- سجل الرسائل -->
    <div class="table-container">
        <div class="table-header">
            <h3><i class="fas fa-history" style="margin-left: 10px; color: var(--info);"></i>آخر الرسائل المرسلة</h3>
        </div>
        <div style="max-height: 400px; overflow-y: auto;">
            <?php if (count($sentMessages) > 0): ?>
                <?php foreach ($sentMessages as $msg): ?>
                <div style="padding: 15px; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span class="badge badge-<?php echo $msg['status'] == 'sent' ? 'success' : 'warning'; ?>">
                            <?php echo $msg['status'] == 'sent' ? 'تم الإرسال' : 'معلق'; ?>
                        </span>
                        <small style="color: var(--text-muted);"><?php echo date('Y/m/d H:i', strtotime($msg['sent_at'])); ?></small>
                    </div>
                    <p style="margin: 0; color: var(--text-secondary);"><?php echo htmlspecialchars(mb_substr($msg['message'], 0, 80)) . (mb_strlen($msg['message']) > 80 ? '...' : ''); ?></p>
                    <small style="color: var(--text-muted);">المستلمين: <?php echo $msg['recipients_count'] ?? 0; ?></small>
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
    const target = document.getElementById('smsTarget').value;
    document.getElementById('classSelector').style.display = target === 'class' ? 'block' : 'none';
    document.getElementById('customNumbers').style.display = target === 'custom' ? 'block' : 'none';
}

document.getElementById('smsMessage').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});

function sendSMS(e) {
    e.preventDefault();
    const form = document.getElementById('smsForm');
    const formData = new FormData(form);
    
    if (!confirm('هل أنت متأكد من إرسال الرسالة؟')) return;
    
    fetch('/ERD/api/sms/send.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'sms.php?success=' + encodeURIComponent(data.message);
            } else { 
                alert(data.message || 'حدث خطأ'); 
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
