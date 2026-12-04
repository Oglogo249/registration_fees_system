<?php
require_once 'config.php';require_admin();$id=(int)($_GET['id']??0);
try{$s=db()->prepare("DELETE FROM students WHERE id=?");$s->execute([$id]);flash('success','تم حذف الطالب.');}catch(PDOException $e){flash('error','لا يمكن حذف الطالب لوجود تسجيلات مرتبطة به.');}
redirect('students.php');
