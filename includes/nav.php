<nav>
    <?php if (isset($_SESSION["user_id"])) { ?>
        <a href="index.php">หน้าหลัก</a>
        <a href="products.php">รายการสินค้า</a>
        <a href="preferences.php">ตั้งค่า</a>
        <span>ผู้ใช้: <?php echo escapeHtml($_SESSION["display_name"]); ?></span>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION["csrf_token"]); ?>">
            <button type="submit">ออกจากระบบ</button>
        </form>
    <?php } else { ?>
        <a href="login.php">เข้าสู่ระบบ</a>
    <?php } ?>
</nav>
