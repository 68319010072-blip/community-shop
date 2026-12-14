<?php
require_once __DIR__.'/../config.php';require_admin();$productCount=(int)db()->query("SELECT COUNT(*) FROM products")->fetchColumn();$orderCount=(int)db()->query("SELECT COUNT(*) FROM orders")->fetchColumn();$sales=(float)db()->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status<>'cancelled'")->fetchColumn();$page_title='แผงควบคุมผู้ดูแล';require __DIR__.'/../includes/header.php';
?>
<h2 class="section-title">แผงควบคุมร้านค้า</h2><p>ยินดีต้อนรับ <?=e($_SESSION['admin_name']??'ผู้ดูแล')?> </p>
<div class="grid"><div class="panel"><h3>สินค้า</h3><p class="price"><?=$productCount?> รายการ</p><a class="btn" href="products.php">จัดการสินค้า</a></div><div class="panel"><h3>คำสั่งซื้อ</h3><p class="price"><?=$orderCount?> รายการ</p><a class="btn" href="orders.php">จัดการคำสั่งซื้อ</a></div><div class="panel"><h3>ยอดคำสั่งซื้อ</h3><p class="price"><?=money($sales)?></p></div></div><p><a class="btn btn-light" href="logout.php">ออกจากระบบ</a></p>
<?php require __DIR__.'/../includes/footer.php'; ?>
