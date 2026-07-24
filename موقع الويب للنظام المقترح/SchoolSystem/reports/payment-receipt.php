<?php
/**
 * إيصال دفع - للطباعة
 * Payment Receipt - Print Version
 */
require_once '../config/database.php';

$paymentId = $_GET['id'] ?? null;
if (!$paymentId) {
    die('معرف الدفعة مطلوب');
}

// جلب بيانات الدفعة
$payment = fetchOne("SELECT p.*, s.full_name, s.student_code, c.class_name, l.level_name
                     FROM payments p
                     LEFT JOIN students s ON p.student_id = s.id
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN levels l ON c.level_id = l.id
                     WHERE p.id = ?", [$paymentId]);

if (!$payment) {
    die('الدفعة غير موجودة');
}

$paymentMethods = [
    'cash' => 'نقداً',
    'bank' => 'تحويل بنكي',
    'check' => 'شيك'
];

// تحويل الرقم لكلمات (مبسط)
function numberToWords($num) {
    $ones = ['', 'واحد', 'اثنان', 'ثلاثة', 'أربعة', 'خمسة', 'ستة', 'سبعة', 'ثمانية', 'تسعة', 'عشرة'];
    if ($num < 11) return $ones[$num];
    return number_format($num) . ' ريال';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إيصال دفع #<?php echo str_pad($payment['id'], 6, '0', STR_PAD_LEFT); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
            background: white;
            padding: 20px;
        }
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 25px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #333;
        }
        .school-name {
            font-size: 18pt;
            font-weight: bold;
            color: #2563eb;
        }
        .receipt-title {
            font-size: 16pt;
            margin-top: 10px;
        }
        .receipt-number {
            font-size: 14pt;
            color: #666;
            margin-top: 5px;
        }
        .details {
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dotted #ccc;
        }
        .detail-row:last-child { border: none; }
        .detail-label { color: #666; }
        .detail-value { font-weight: bold; }
        .amount-box {
            text-align: center;
            background: #f0f9ff;
            border: 2px solid #2563eb;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }
        .amount-label { color: #666; font-size: 12pt; }
        .amount-value {
            font-size: 28pt;
            font-weight: bold;
            color: #2563eb;
        }
        .amount-words {
            font-size: 10pt;
            color: #666;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px dashed #333;
            font-size: 10pt;
            color: #666;
        }
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature div {
            text-align: center;
            width: 45%;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
        }
        .stamp {
            width: 80px;
            height: 80px;
            border: 2px solid #2563eb;
            border-radius: 50%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-weight: bold;
            font-size: 10pt;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            .receipt { border: 1px solid #000; }
        }
        .print-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ طباعة</button>
    
    <div class="receipt">
        <div class="header">
            <div class="school-name">مدرسة مكة الأهلية</div>
            <div class="receipt-title">إيصال استلام</div>
            <div class="receipt-number">#<?php echo str_pad($payment['id'], 6, '0', STR_PAD_LEFT); ?></div>
        </div>
        
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">التاريخ:</span>
                <span class="detail-value"><?php echo date('Y/m/d', strtotime($payment['created_at'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">اسم الطالب:</span>
                <span class="detail-value"><?php echo htmlspecialchars($payment['full_name'] ?? 'غير محدد'); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">كود الطالب:</span>
                <span class="detail-value"><?php echo $payment['student_code'] ?? '-'; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">الصف:</span>
                <span class="detail-value"><?php echo htmlspecialchars($payment['level_name'] ?? ''); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">طريقة الدفع:</span>
                <span class="detail-value"><?php echo $paymentMethods[$payment['payment_method']] ?? 'نقداً'; ?></span>
            </div>
        </div>
        
        <div class="amount-box">
            <div class="amount-label">المبلغ المستلم</div>
            <div class="amount-value"><?php echo number_format($payment['amount']); ?></div>
            <div class="amount-words">ريال يمني فقط لا غير</div>
        </div>
        
        <?php if ($payment['notes']): ?>
        <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            <strong>ملاحظات:</strong> <?php echo htmlspecialchars($payment['notes']); ?>
        </div>
        <?php endif; ?>
        
        <div class="signature">
            <div>
                <div class="signature-line">المستلم</div>
            </div>
            <div>
                <div class="stamp">ختم<br>المدرسة</div>
            </div>
        </div>
        
        <div class="footer">
            <p>هذا الإيصال وثيقة رسمية - يرجى الاحتفاظ به</p>
            <p>تاريخ الطباعة: <?php echo date('Y/m/d H:i'); ?></p>
        </div>
    </div>
</body>
</html>
