<?php
require_once __DIR__ . "/includes/auth.php";
$pageTitle = "หน้าหลัก";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<main>
    <h1>หน้าหลัก</h1>
    <p>ยินดีต้อนรับสู่ระบบจัดการสินค้า</p>
    <a href="products.php">ดูรายการสินค้า</a>
</main>
<?php
require __DIR__ . "/includes/footer.php";
?>