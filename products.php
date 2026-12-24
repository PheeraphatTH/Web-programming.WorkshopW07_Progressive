<?php
require_once __DIR__ . "/includes/auth.php";
$products = require __DIR__ . "/data/products.php";
$total = 0;

foreach ($products as $product) {
    $total += calculateStockValue($product["price"], $product["quantity"]);
}

$tableView = "normal";
if (isset($_COOKIE["table_view"]) && $_COOKIE["table_view"] === "compact") {
    $tableView = "compact";
}

$pageTitle = "รายการสินค้า";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<main>
    <h1>รายการสินค้า</h1>
    <p>
        จำนวนรายการ: <?php echo count($products); ?>
        | มูลค่าคงคลัง: <?php echo formatPrice($total); ?> บาท
    </p>
    <table class="<?php echo escapeHtml($tableView); ?>">
        <thead>
            <tr>
                <th>รหัส</th>
                <th>สินค้า</th>
                <th>ราคา</th>
                <th>จำนวน</th>
                <th>มูลค่า</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) { ?>
                <tr>
                    <td><?php echo escapeHtml($product["id"]); ?></td>
                    <td><?php echo escapeHtml($product["name"]); ?></td>
                    <td><?php echo formatPrice($product["price"]); ?></td>
                    <td><?php echo $product["quantity"]; ?></td>
                    <td><?php echo formatPrice(calculateStockValue($product["price"], $product["quantity"])); ?></td>
                    <td><?php echo escapeHtml(getStockStatus($product["quantity"])); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
<?php
require __DIR__ . "/includes/footer.php";
?>