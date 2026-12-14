<?php
require_once __DIR__.'/config.php';$order=$_SESSION['last_order']??null;$page_title='สั่งซื้อสำเร็จ';require __DIR__.'/includes/header.php';
?>
<div class="panel"><h2>ขอบคุณที่สั่งซื้อสินค้า</h2><?php if($order):?><p>รหัสคำสั่งซื้อของคุณคือ</p><h2><?=e($order['code'])?></h2><p>กรุณาจดรหัสคำสั่งซื้อและใช้เบอร์โทรศัพท์เพื่อติดตามพัสดุ</p><a class="btn" href="track.php">ติดตามคำสั่งซื้อ</a><?php else:?><p>ไม่พบข้อมูลคำสั่งซื้อล่าสุด</p><?php endif;?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
