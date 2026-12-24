<?php
function formatPrice($price)
{
    return number_format($price, 2);
}

function calculateStockValue($price, $quantity)
{
    return $price * $quantity;
}

function getStockStatus($quantity)
{
    if ($quantity > 0) {
        return "มีสินค้า";
    }

    return "สินค้าหมด";
}

function escapeHtml($value)
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
