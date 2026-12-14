<?php
require_once __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['product_id']??0); $action=$_POST['action']??'';
  if($action==='add' && $id>0){$_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1;}
  if($action==='update'){foreach(($_POST['qty']??[]) as $pid=>$qty){$pid=(int)$pid;$qty=(int)$qty;if($qty<=0)unset($_SESSION['cart'][$pid]);else $_SESSION['cart'][$pid]=min($qty,99);}}
  if($action==='remove'){unset($_SESSION['cart'][$id]);}
  header('Location: cart.php');exit;
}
$cart=$_SESSION['cart']??[];$items=[];$total=0;
if($cart){$ids=array_map('intval',array_keys($cart));$marks=implode(',',array_fill(0,count($ids),'?'));$st=db()->prepare("SELECT * FROM products WHERE id IN ($marks)");$st->execute($ids);$items=$st->fetchAll();}
$page_title='ตะกร้าสินค้า';require __DIR__.'/includes/header.php';
?>
<h2 class="section-title">🛒 ตะกร้าสินค้าของคุณ</h2>
<?php if(!$items): ?><div class="panel"><p>ยังไม่มีสินค้าในตะกร้า</p><a class="btn" href="products.php">เลือกซื้อสินค้า</a></div><?php else: ?>
<form method="post" class="panel"><input type="hidden" name="action" value="update"><div class="table-wrap"><table><thead><tr><th>สินค้า</th><th>ราคา</th><th>จำนวน</th><th>รวม</th><th>จัดการ</th></tr></thead><tbody>
<?php foreach($items as $p):$qty=(int)($cart[$p['id']]??0);$sub=$qty*(float)$p['price'];$total+=$sub;?><tr><td><?=e($p['name'])?></td><td><?=money($p['price'])?></td><td><input class="form-control qty" type="number" min="0" max="99" name="qty[<?= (int)$p['id']?>]" value="<?=$qty?>"></td><td><?=money($sub)?></td><td><button type="submit" form="remove<?= (int)$p['id']?>" class="btn-light">ลบ</button></td></tr><?php endforeach;?>
</tbody></table></div><p class="price">ยอดรวม <?=money($total)?></p><div class="row"><button type="submit">ปรับปรุงจำนวน</button><a class="btn" href="checkout.php">ดำเนินการสั่งซื้อ</a></div></form>
<?php foreach($items as $p):?><form id="remove<?= (int)$p['id']?>" method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$p['id']?>"></form><?php endforeach;?>
<?php endif; ?><?php require __DIR__.'/includes/footer.php'; ?>
