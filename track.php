<?php
require_once __DIR__.'/config.php';$order=null;$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){$code=trim($_POST['order_code']??'');$phone=trim($_POST['phone']??'');if($code&&$phone){$st=db()->prepare("SELECT * FROM orders WHERE order_code=? AND phone=? LIMIT 1");$st->execute([$code,$phone]);$order=$st->fetch();if(!$order)$error='ไม่พบคำสั่งซื้อ กรุณาตรวจสอบรหัสและเบอร์โทรศัพท์';}else $error='กรุณากรอกข้อมูลให้ครบ';}
$page_title='ติดตามพัสดุ';require __DIR__.'/includes/header.php';
?>
<h2 class="section-title">📦 ติดตามสถานะคำสั่งซื้อ</h2><form method="post" class="panel"><label class="form-label">รหัสคำสั่งซื้อ</label><input class="form-control" name="order_code" required value="<?=e($_POST['order_code']??($_SESSION['last_order']['code']??''))?>"><label class="form-label">เบอร์โทรศัพท์ผู้สั่งซื้อ</label><input class="form-control" name="phone" required value="<?=e($_POST['phone']??($_SESSION['last_order']['phone']??''))?>"><button>ตรวจสอบสถานะ</button></form>
<?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<?php if($order):?><div class="panel"><h3>คำสั่งซื้อ <?=e($order['order_code'])?></h3><p>ผู้รับ: <?=e($order['customer_name'])?></p><p>ยอดรวม: <?=money($order['total'])?></p><p>สถานะ: <span class="status"><?=e(status_th($order['status']))?></span></p><p>วันที่สั่งซื้อ: <?=e($order['created_at'])?></p><?php if($order['tracking_number']):?><p>เลขพัสดุ: <?=e($order['tracking_number'])?></p><?php endif;?></div><?php endif;?>
<?php require __DIR__.'/includes/footer.php'; ?>
