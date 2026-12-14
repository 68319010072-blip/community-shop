
<?php
// กำหนดชื่อหน้าเว็บไซต์
$page_title = $page_title ?? 'ผลิตภัณฑ์ชุมชน (ตะกร้าสาน)';

// ตรวจสอบว่าอยู่ในโฟลเดอร์ admin หรือไม่
$root = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false)
    ? '../'
    : '';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($page_title) ?></title>

    <!-- เชื่อมต่อไฟล์ CSS -->
    <link rel="stylesheet" href="<?= $root ?>assets/style.css?v=2">
</head>

<body>

<!-- ส่วนหัวเว็บไซต์ -->
<header class="site-header">

    <a class="brand" href="<?= $root ?>index.php">
        🧺 ผลิตภัณฑ์ชุมชน
    </a>

    <!-- เมนูหลัก -->
    <nav>
        <a href="<?= $root ?>index.php">
            หน้าแรก
        </a>

        <a href="<?= $root ?>products.php">
            สินค้าทั้งหมด
        </a>

        <a href="<?= $root ?>cart.php">
            ตะกร้าสินค้า (<?= cart_count() ?>)
        </a>

        <a href="<?= $root ?>track.php">
            ติดตามพัสดุ
        </a>

        <a href="<?= $root ?>admin/login.php">
            ผู้ดูแลร้าน
        </a>
    </nav>

</header>

<!-- เริ่มเนื้อหาหน้าเว็บไซต์ -->
<main class="container">
