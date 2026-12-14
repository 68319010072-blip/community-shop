
<?php
session_start();
require_once __DIR__ . '/config.php';

$pdo = db();
$products = [];
$db_error = '';

try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $error) {
    $db_error = "ไม่สามารถโหลดข้อมูลสินค้าได้";
}

// เพิ่มสินค้าลงตะกร้า
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int)($_POST['product_id'] ?? 0);

    if ($id > 0) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }

    header("Location: index.php");
    exit;
}

$cart_count = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ผลิตภัณฑ์ชุมชน ตะกร้าสาน</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Tahoma, sans-serif;
    background: #f8f5ec;
    color: #443522;
}

header {
    background: #526b3d;
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
}

header a {
    color: white;
    text-decoration: none;
    margin: 10px;
}

nav {
    background: #e7ddc8;
    padding: 15px;
    text-align: center;
}

nav a {
    color: #526b3d;
    text-decoration: none;
    margin: 10px;
}

.banner {
    background: #d9c5a1;
    text-align: center;
    padding: 60px 15px;
}

.banner h2 {
    color: #40552f;
    font-size: 30px;
}

.container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 20px;
}

h2 {
    text-align: center;
    color: #526b3d;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 10px #0002;
}

.product-card img {
    width: 100%;
    aspect-ratio: 1 / 1;
    height: auto;
    object-fit: cover;
    display: block;
}

.product-info {
    padding: 18px;
}

.product-info h3 {
    color: #526b3d;
}

.price {
    color: #a45b24;
    font-size: 20px;
    font-weight: bold;
    margin: 15px 0;
}

.btn {
    background: #526b3d;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 7px;
    width: 100%;
    cursor: pointer;
}

.btn:hover {
    background: #384b29;
}

.empty, .error {
    text-align: center;
    padding: 25px;
    background: white;
    border-radius: 10px;
}

.error {
    color: red;
}

footer {
    background: #526b3d;
    color: white;
    text-align: center;
    padding: 25px;
}
</style>
</head>

<body>

<header>
    <h1>🧺 ผลิตภัณฑ์ชุมชน</h1>
    <div>
        <a href="index.php">หน้าแรก</a>
        <a href="cart.php">🛒 ตะกร้า (<?php echo $cart_count; ?>)</a>
        <a href="login.php">ผู้ดูแลร้าน</a>
    </div>
</header>

<nav>
    <a href="index.php">หน้าแรก</a>
    <a href="#products">สินค้าทั้งหมด</a>
    <a href="cart.php">ตะกร้าสินค้า</a>
    <a href="track.php">ติดตามพัสดุ</a>
</nav>

<section class="banner">
    <h2>ผลิตภัณฑ์ตะกร้าสานจากชุมชน</h2>
    <p>งานหัตถกรรมจากภูมิปัญญาท้องถิ่น</p>
</section>

<div class="container" id="products">

<h2>🧺 สินค้าของเรา</h2>

<?php if ($db_error): ?>
    <div class="error"><?php echo e($db_error); ?></div>
<?php endif; ?>

<?php if (!empty($products)): ?>

<div class="products">

<?php foreach ($products as $product): ?>

<div class="product-card">

<?php
$image = trim($product['image'] ?? '');
$image_path = 'uploads/' . basename($image);
?>

<img
    src="<?php echo e($image_path); ?>"
    alt="<?php echo e($product['name'] ?? 'สินค้า'); ?>"
    onerror="this.onerror=null; this.src='https://placehold.co/400x400?text=No+Image';"
>

<div class="product-info">

<h3><?php echo e($product['name'] ?? 'สินค้า'); ?></h3>

<p><?php echo e($product['description'] ?? 'ผลิตภัณฑ์ชุมชน'); ?></p>

<div class="price">
<?php echo money($product['price'] ?? 0); ?>
</div>

<form method="POST">
<input type="hidden" name="product_id"
value="<?php echo (int)$product['id']; ?>">

<button type="submit" name="add_to_cart" class="btn">
🛒 เพิ่มลงตะกร้า
</button>
</form>

</div>
</div>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="empty">
<h3>ยังไม่มีสินค้าในระบบ</h3>
<p>กรุณาเพิ่มสินค้าผ่านระบบผู้ดูแลร้าน</p>
</div>

<?php endif; ?>

</div>

<footer>
<p>© 2026 ผลิตภัณฑ์ชุมชน (ตะกร้าสาน)</p>
<p>สนับสนุนสินค้าชุมชน สืบสานภูมิปัญญาท้องถิ่น</p>
</footer>

</body>
</html>
