<?php
$page_title = $page_title ?? 'ผลิตภัณฑ์ชุมชน (ตะกร้าสาน)';
$root = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false) ? '../' : '';
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<link rel="stylesheet" href="<?= $root ?>assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= $root ?>index.php">🧺 ผลิตภัณฑ์ชุมชน</a>
  <nav>
    <a href="<?= $root ?>index.php">หน้าแรก</a>
    <a href="<?= $root ?>products.php">สินค้าทั้งหมด</a>
    <a href="<?= $root ?>cart.php">ตะกร้า (<?= cart_count() ?>)</a>
    <a href="<?= $root ?>track.php">ติดตามพัสดุ</a>
    <a href="<?= $root ?>admin/login.php">ผู้ดูแลร้าน</a>
  </nav>
</header>
<main class="container">
