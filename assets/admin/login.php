<?php
require_once __DIR__.'/../config.php';if(!empty($_SESSION['admin_id'])){header('Location: dashboard.php');exit;}$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){$st=db()->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");$st->execute([trim($_POST['username']??'')]);$a=$st->fetch();if($a&&password_verify($_POST['password']??'',$a['password'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_name']=$a['name'];header('Location: dashboard.php');exit;}else $error='ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';}
$page_title='เข้าสู่ระบบผู้ดูแล';require __DIR__.'/../includes/header.php';
?>
<div class="panel" style="max-width:480px;margin:35px auto"><h2>เข้าสู่ระบบผู้ดูแลร้าน</h2><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?><form method="post"><label class="form-label">ชื่อผู้ใช้</label><input class="form-control" name="username" required><label class="form-label">รหัสผ่าน</label><input class="form-control" type="password" name="password" required><button class="btn-block">เข้าสู่ระบบ</button></form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
