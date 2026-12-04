<?php
require_once 'config.php'; require_login(); $pageTitle='إدارة الطلاب'; $active='students';
$q=trim($_GET['q']??''); $sql="SELECT * FROM students"; $args=[];
if($q!==''){$sql.=" WHERE student_no LIKE ? OR full_name LIKE ? OR phone LIKE ?";$args=["%$q%","%$q%","%$q%"];}
$sql.=" ORDER BY id DESC";$stmt=db()->prepare($sql);$stmt->execute($args);$rows=$stmt->fetchAll();require 'includes/header.php';?>
<div class="toolbar"><span class="muted">إدارة ملفات الطلاب وبيانات أولياء الأمور</span><a class="btn" href="student_form.php">＋ إضافة طالب</a></div>
<section class="panel"><form class="searchbar"><input name="q" value="<?=e($q)?>" placeholder="ابحث بالاسم أو رقم الطالب أو الهاتف"><button class="btn">بحث</button><a class="btn btn-light" href="students.php">إلغاء</a></form>
<div class="table-wrap"><table><thead><tr><th>الصورة</th><th>رقم الطالب</th><th>اسم الطالب</th><th>النوع</th><th>الهاتف</th><th>ولي الأمر</th><th>تاريخ الإضافة</th><th>الإجراءات</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?php if(!empty($r['photo_path'])):?><img src="<?=e($r['photo_path'])?>" alt="" style="width:42px;height:48px;object-fit:cover;border-radius:7px"><?php else:?>—<?php endif;?></td><td><?=e($r['student_no'])?></td><td><b><?=e($r['full_name'])?></b></td><td><?=e($r['gender'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['guardian_name'])?></td><td><?=e($r['created_at'])?></td><td><div class="actions"><a class="btn btn-light" href="student_form.php?id=<?=$r['id']?>">تعديل</a><a class="btn btn-danger" data-confirm="هل تريد حذف الطالب؟" href="student_delete.php?id=<?=$r['id']?>">حذف</a></div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="empty">لا توجد بيانات مطابقة.</td></tr><?php endif;?></tbody></table></div></section><?php require 'includes/footer.php';?>
