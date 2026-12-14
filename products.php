
<?php
require_once __DIR__.'/config.php';

$products = db()->query(
    "SELECT * FROM products ORDER BY id DESC"
)->fetchAll();

$page_title = 'สินค้าทั้งหมด';

require __DIR__.'/includes/header.php';
?>

<style>
/* ===== จัดหน้าสินค้า ===== */

.grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    align-items: stretch;
}

/* ===== กำหนดขนาดรูปสินค้า ===== */

.grid .card > img {
    width: 100% !important;
    height: 200px !important;
    aspect-ratio: auto !important;
    object-fit: cover !important;
    object-position: center !important;
    display: block;
    background: #eee;
}

/* ===== กล่องสินค้า ===== */

.grid .card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-width: 0;
}

/* ===== รายละเอียดสินค้า ===== */

.grid .card-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

/* ชื่อสินค้า */

.grid .card h3 {
    font-size: 16px;
    min-height: 28px;
    margin: 0 0 8px;
    color: #526b3d;
}

/* รายละเอียด */

.grid .card p {
    font-size: 13px;
    line-height: 1.6;
    flex: 1;
}

/* ราคา */

.grid .card .price {
    font-size: 18px;
    font-weight: bold;
    color: #a45b24;
}

/* ปุ่มเพิ่มลงตะกร้า */

.grid .card form {
    margin-top: auto;
}

.grid .card button {
    width: 100%;
}

/* ===== หน้าจอแท็บเล็ต ===== */

@media (max-width: 900px) {
    .grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* ===== หน้าจอโทรศัพท์ ===== */

@media (max-width: 500px) {
    .grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .grid .card > img {
        height: 150px !important;
    }

    .grid .card-body {
        padding: 10px;
    }

    .grid .card h3 {
        font-size: 14px;
    }
}
</style>

<h2 class="section-title">สินค้าทั้งหมด</h2>

<?php if (!$products): ?>

    <div class="panel">
        ยังไม่มีสินค้าในระบบ
    </div>

<?php else: ?>

<div class="grid">

    <?php foreach ($products as $p):

        $img = trim((string)($p['image'] ?? ''));

    ?>

    <article class="card">

        <img
            src="<?= e($img ? 'uploads/'.basename($img) : '') ?>"
            alt="<?= e($p['name']) ?>"
            onerror="this.onerror=null;this.src='https://placehold.co/500x500?text=No+Image'"
        >

        <div class="card-body">

            <h3>
                <?= e($p['name']) ?>
            </h3>

            <p>
                <?= e($p['description']) ?>
            </p>

            <div class="price">
                <?= money($p['price']) ?>
            </div>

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

                <button class="btn-block">
                    เพิ่มลงตะกร้า
                </button>

            </form>

        </div>

    </article>

    <?php endforeach; ?>

</div>

<?php endif; ?>

<?php require __DIR__.'/includes/footer.php'; ?>
