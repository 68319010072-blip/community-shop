
<?php
require_once __DIR__ . '/config.php';

// ดึงสินค้าแนะนำ 8 รายการ
$products = db()->query(
    "SELECT * FROM products ORDER BY id DESC LIMIT 8"
)->fetchAll();

$page_title = 'หน้าหลัก';

require __DIR__ . '/includes/header.php';
?>

<style>

/* =================================
   หน้าแรก COMMUNITY BASKET SHOP
================================= */

/* ===== ภาพพื้นหลังหลัก ===== */

.home-hero {
    min-height: 430px;

    background-image:
        linear-gradient(
            rgba(30,45,22,0.30),
            rgba(30,45,22,0.30)
        ),
        url('assets/images/community-weaving.jpg');

    background-position: center center;
    background-size: cover;
    background-repeat: no-repeat;

    display: flex;
    align-items: center;
    justify-content: center;

    text-align: center;
    border-radius: 18px;
    padding: 35px;
    margin-bottom: 35px;
    color: white;
    overflow: hidden;
}

/* เนื้อหาบนภาพ */

.home-hero-content {
    max-width: 750px;
    width: 100%;
}

.home-hero h1 {
    color: white;
    font-size: 36px;
    line-height: 1.5;
    margin: 0 0 15px;
    text-shadow: 1px 2px 5px #333;
}

.home-hero p {
    color: white;
    font-size: 18px;
    margin-bottom: 25px;
    text-shadow: 1px 2px 4px #333;
}

/* ปุ่มเลือกสินค้า */

.home-hero a {
    display: inline-block;
    background: #e3bd78;
    color: #40552f;
    padding: 13px 28px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.home-hero a:hover {
    background: #f0d39b;
    transform: translateY(-2px);
}

/* ===== หัวข้อ ===== */

.home-title {
    text-align: center;
    color: #526b3d;
    margin: 30px 0;
    font-size: 23px;
}

/* ===== จุดเด่นร้านค้า ===== */

.home-features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin: 30px 0 40px;
}

.home-feature {
    background: #e8dfc9;
    padding: 22px;
    border-radius: 12px;
    text-align: center;
}

.home-feature h3 {
    color: #526b3d;
    margin-top: 0;
}

.home-feature p {
    margin-bottom: 0;
}

/* ===== ตารางสินค้า ===== */

.home-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    align-items: stretch;
}

/* ===== กล่องสินค้า ===== */

.home-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 12px #00000012;

    display: flex;
    flex-direction: column;
    height: 100%;
}

/* ===== รูปสินค้าทุกใบ ===== */

.home-card > img {
    width: 100%;
    height: 200px;
    object-fit: contain;
    object-position: center center;
    display: block;
    background: #fff;
}

/* ===== รายละเอียดสินค้า ===== */

.home-card-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.home-card h3 {
    color: #526b3d;
    font-size: 16px;
    margin: 0 0 8px;
}

.home-card p {
    font-size: 13px;
    line-height: 1.6;
    flex: 1;
}

/* ===== ราคา ===== */

.home-price {
    color: #a45b24;
    font-size: 19px;
    font-weight: bold;
    margin: 10px 0;
}

/* ===== ปุ่มเพิ่มลงตะกร้า ===== */

.home-card form {
    margin-top: auto;
}

.home-card button {
    width: 100%;
}

/* ===== ปุ่มดูสินค้าทั้งหมด ===== */

.home-more {
    text-align: center;
    margin: 35px 0;
}

.home-more a {
    display: inline-block;
    background: #526b3d;
    color: white;
    padding: 13px 30px;
    border-radius: 9px;
    text-decoration: none;
}

.home-more a:hover {
    background: #384b29;
}

/* ===== มือถือและแท็บเล็ต ===== */

@media (max-width: 900px) {

    .home-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

/* ===== โทรศัพท์ ===== */

@media (max-width: 650px) {

    .home-hero {
        min-height: 350px;
        padding: 20px;
    }

    .home-hero h1 {
        font-size: 25px;
    }

    .home-hero p {
        font-size: 15px;
    }

    .home-features {
        grid-template-columns: 1fr;
    }

    .home-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .home-card > img {
        height: 160px;
    }

    .home-card-body {
        padding: 10px;
    }

    .home-card h3 {
        font-size: 14px;
    }

}

</style>


<!-- =================================
     ภาพหลักหน้าแรก
================================= -->

<section class="home-hero">

    <div class="home-hero-content">

        <h1>
            ผลิตภัณฑ์ตะกร้าสานจากชุมชน
        </h1>

        <p>
            สืบสานภูมิปัญญาท้องถิ่น
            สนับสนุนงานหัตถกรรมไทย
            สวยงาม ใช้งานได้จริง
        </p>

        <a href="products.php">
            เลือกชมสินค้าทั้งหมด
        </a>

    </div>

</section>


<!-- =================================
     จุดเด่นของร้านค้า
================================= -->

<h2 class="home-title">
    ทำไมต้องเลือกตะกร้าสานจากชุมชน
</h2>

<div class="home-features">

    <div class="home-feature">

        <h3>🌿 วัสดุธรรมชาติ</h3>

        <p>
            เลือกใช้วัสดุสำหรับงานจักสาน
        </p>

    </div>

    <div class="home-feature">

        <h3>🧺 งานฝีมือชุมชน</h3>

        <p>
            สืบสานภูมิปัญญาท้องถิ่น
        </p>

    </div>

    <div class="home-feature">

        <h3>❤️ สนับสนุนชุมชน</h3>

        <p>
            ช่วยสร้างรายได้ให้ผู้ผลิตในท้องถิ่น
        </p>

    </div>

</div>


<!-- =================================
     สินค้าแนะนำ
================================= -->

<h2 class="home-title">
    สินค้าแนะนำ
</h2>

<?php if (!$products): ?>

    <div class="panel">
        ยังไม่มีสินค้าในระบบ
    </div>

<?php else: ?>

<div class="home-grid">

    <?php foreach ($products as $p):

        $img = trim((string)($p['image'] ?? ''));

    ?>

    <article class="home-card">

        <!-- รูปสินค้า -->

        <img
            src="<?= e($img ? 'uploads/'.basename($img) : '') ?>"
            alt="<?= e($p['name']) ?>"
            onerror="this.onerror=null;this.src='https://placehold.co/500x500?text=No+Image'"
        >

        <div class="home-card-body">

            <!-- ชื่อสินค้า -->

            <h3>
                <?= e($p['name']) ?>
            </h3>

            <!-- รายละเอียด -->

            <p>
                <?= e($p['description']) ?>
            </p>

            <!-- ราคา -->

            <div class="home-price">
                <?= money($p['price']) ?>
            </div>

            <!-- เพิ่มลงตะกร้า -->

            <form method="post" action="cart.php">

                <input
                    type="hidden"
                    name="product_id"
                    value="<?= (int)$p['id'] ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="add"
                >

                <button type="submit">
                    เพิ่มลงตะกร้า
                </button>

            </form>

        </div>

    </article>

    <?php endforeach; ?>

</div>

<?php endif; ?>


<!-- =================================
     ปุ่มดูสินค้าทั้งหมด
================================= -->

<div class="home-more">

    <a href="products.php">
        ดูสินค้าทั้งหมด
    </a>

</div>


<?php require __DIR__ . '/includes/footer.php'; ?>
