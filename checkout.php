<?php
require_once __DIR__.'/config.php';
$cart=$_SESSION['cart']??[];$errors=[];$items=[];$total=0;
if($cart){$ids=array_map('intval',array_keys($cart));$marks=implode(',',array_fill(0,count($ids),'?'));$st=db()->prepare("SELECT * FROM products WHERE id IN ($marks)");$st->execute($ids);$items=$st->fetchAll();foreach($items as $p)$total+=(int)$cart[$p['id']]*(float)$p['price'];}
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['customer_name']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['address']??'');$payment=$_POST['payment_method']??'cod';
if(!$items)$errors[]='ไม่มีสินค้าในตะกร้า';if($name==='')$errors[]='กรุณากรอกชื่อผู้รับ';if($phone==='')$errors[]='กรุณากรอกเบอร์โทรศัพท์';if($address==='')$errors[]='กรุณากรอกที่อยู่จัดส่ง';if(!in_array($payment,['cod','transfer'],true))$errors[]='กรุณาเลือกวิธีชำระเงิน';
if(!$errors){
$pdo=db();$pdo->beginTransaction();
try{$code='CB'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
$st=$pdo->prepare("INSERT INTO orders(order_code,customer_name,phone,address,payment_method,total,status,created_at) VALUES(?,?,?,?,?,?,?,NOW())");
$st->execute([$code,$name,$phone,$address,$payment,$total,'pending']);$orderId=(int)$pdo->lastInsertId();
$detail=$pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,price,quantity,subtotal) VALUES(?,?,?,?,?,?)");
foreach($items as $p){$q=(int)$cart[$p['id']];$detail->execute([$orderId,$p['id'],$p['name'],$p['price'],$q,$q*(float)$p['price']]);}
$pdo->commit();$_SESSION['cart']=[];$_SESSION['last_order']=['code'=>$code,'phone'=>$phone];header('Location: order_success.php');exit;
}catch(Throwable $e){$pdo->rollBack();$errors[]='บันทึกคำสั่งซื้อไม่สำเร็จ กรุณาตรวจสอบตารางฐานข้อมูล';}
}}
$page_title='ยืนยันคำสั่งซื้อ';require __DIR__.'/includes/header.php';
?>
<h2 class="section-title">ยืนยันคำสั่งซื้อ</h2>
<?php foreach($errors as $er):?><div class="error"><?=e($er)?></div><?php endforeach;?>
<?php if(!$items):?><div class="panel">ไม่มีสินค้าในตะกร้า <a href="products.php">กลับไปเลือกสินค้า</a></div><?php else:?>
<form method="post" class="panel"><label class="form-label">ชื่อผู้รับ</label><input class="form-control" name="customer_name" required value="<?=e($_POST['customer_name']??'')?>">
<label class="form-label">เบอร์โทรศัพท์</label><input class="form-control" name="phone" required value="<?=e($_POST['phone']??'')?>">
<label class="form-label">ที่อยู่จัดส่ง</label><textarea class="form-control" name="address" rows="4" required><?=e($_POST['address']??'')?></textarea>
<label class="form-label">วิธีชำระเงิน</label><select class="form-control" name="payment_method"><option value="cod">เก็บเงินปลายทาง</option><option value="transfer">โอนเงิน (ติดต่อร้านเพื่อรับข้อมูลชำระเงิน)</option></select>
<p class="price">ยอดชำระ <?=money($total)?></p><button type="submit">ยืนยันคำสั่งซื้อ</button></form><?php endif;?>
<?php require __DIR__.'/includes/footer.php'; ?>
