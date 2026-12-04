<?php
require_once 'config.php'; require_login();
$pageTitle='لوحة التحكم'; $active='dashboard';
$pdo=db();
$students=(int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$enrollments=(int)$pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
$collected=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments")->fetchColumn();
$due=(float)$pdo->query("SELECT COALESCE(SUM(total_amount-discount),0) FROM enrollments")->fetchColumn()-$collected;
$recent=$pdo->query("SELECT p.id,p.receipt_no,p.amount,p.paid_at,s.full_name FROM payments p JOIN enrollments en ON en.id=p.enrollment_id JOIN students s ON s.id=en.student_id ORDER BY p.id DESC LIMIT 8")->fetchAll();
require 'includes/header.php';
?>
<div class="grid stats">
<div class="stat"><div class="stat-label">إجمالي الطلاب</div><div class="stat-value"><?=number_format($students)?></div><div class="stat-icon">♙</div></div>
<div class="stat"><div class="stat-label">عمليات التسجيل</div><div class="stat-value"><?=number_format($enrollments)?></div><div class="stat-icon">▣</div></div>
<div class="stat"><div class="stat-label">إجمالي التحصيل</div><div class="stat-value"><?=money($collected)?></div><div class="stat-icon">＄</div></div>
<div class="stat"><div class="stat-label">المبالغ المتبقية</div><div class="stat-value"><?=money(max(0,$due))?></div><div class="stat-icon">◷</div></div>
</div>
<div class="grid two-col">
<section class="panel"><div class="panel-head"><div><h2>آخر عمليات السداد</h2><span class="muted">أحدث الإيصالات المسجلة في النظام</span></div><a class="btn btn-light" href="payments.php">عرض الكل</a></div>
<div class="table-wrap"><table><thead><tr><th>رقم الإيصال</th><th>اسم الطالب</th><th>المبلغ</th><th>التاريخ</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?=e($r['receipt_no'])?></td><td><?=e($r['full_name'])?></td><td><?=money($r['amount'])?></td><td><?=e($r['paid_at'])?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="4" class="empty">لا توجد عمليات سداد حتى الآن.</td></tr><?php endif; ?>
</tbody></table></div></section>
<section class="panel"><div class="panel-head"><h2>اختصارات سريعة</h2></div><div class="grid">
<a class="btn" href="student_form.php">＋ إضافة طالب جديد</a><a class="btn btn-light" href="enrollment_form.php">إنشاء تسجيل جديد</a><a class="btn btn-light" href="payment_form.php">تسجيل دفعة جديدة</a><a class="btn btn-light" href="reports.php">عرض التقارير المالية</a>
</div><p class="muted" style="margin-top:25px">يتم تحديث مؤشرات لوحة التحكم تلقائياً وفق بيانات قاعدة البيانات.</p></section>
</div>
<?php require 'includes/footer.php'; ?>
