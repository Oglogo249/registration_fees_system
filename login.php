<?php
require_once 'config.php';
if (!empty($_SESSION['user'])) redirect('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $stmt=db()->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([trim($_POST['username']??'')]);
    $user=$stmt->fetch();
    if ($user && password_verify($_POST['password']??'', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user']=['id'=>$user['id'],'full_name'=>$user['full_name'],'username'=>$user['username'],'role'=>$user['role']];
        redirect('dashboard.php');
    }
    $error='اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>تسجيل الدخول</title><link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><form class="login-box" method="post"><div class="brand-mark">إ</div><h1>كلية الإمارات للعلوم والتكنولوجيا</h1><p>بوابة إدارة القبول والتسجيل والرسوم</p>
<?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="field"><label>اسم المستخدم</label><input name="username" required autofocus placeholder="أدخل اسم المستخدم"></div>
<div class="field"><label>كلمة المرور</label><input type="password" name="password" required placeholder="أدخل كلمة المرور"></div>
<button class="btn" type="submit">تسجيل الدخول ←</button><div class="hint"><a href="index.php" class="btn">العودة إلى الصفحة الرئيسية</a><br><br> </div>
</form></body></html>
