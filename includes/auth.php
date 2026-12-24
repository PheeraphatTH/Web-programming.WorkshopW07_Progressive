<?php
require_once __DIR__ . "/bootstrap.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php", true, 302);
    exit;
}
