<nav>
    <?php if (isset($_SESSION["user"])) { ?>
        <a href="index.php">หน้าหลัก</a>
        <a href="products.php">รายการสินค้า</a>
        <a href="preferences.php">ตั้งค่า</a>
        <span>ผู้ใช้: <?php echo escapeHtml($_SESSION["user"]); ?></span>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo escapeHtml(csrfToken()); ?>">
            <button type="submit">ออกจากระบบ</button>
        </form>
    <?php } else { ?>
        <a href="login.php">เข้าสู่ระบบ</a>
    <?php } ?>
</nav>
