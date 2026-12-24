<?php
require_once __DIR__ . "/includes/auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validCsrfToken()) {
        http_response_code(400);
        exit("Invalid request.");
    }

    $cookieParams = session_get_cookie_params();
    $cookieOptions = array(
        "path" => APP_BASE_PATH,
        "secure" => $cookieParams["secure"],
        "httponly" => true,
        "samesite" => "Lax"
    );

    if (isset($_POST["reset"]) && $_POST["reset"] === "yes") {
        $cookieOptions["expires"] = time() - 3600;
        $cookieCleared = setcookie("table_view", "", $cookieOptions);

        if (!$cookieCleared) {
            error_log("Unable to clear the table preference cookie.");
            http_response_code(500);
            exit("Unable to reset the preference.");
        }

        header("Location: products.php", true, 303);
        exit;
    }

    if (
        isset($_POST["table_view"])
        && is_string($_POST["table_view"])
        && in_array($_POST["table_view"], array("normal", "compact"), true)
    ) {
        $cookieOptions["expires"] = time() + (7 * 24 * 60 * 60);
        $cookieSaved = setcookie("table_view", $_POST["table_view"], $cookieOptions);

        if (!$cookieSaved) {
            error_log("Unable to save the table preference cookie.");
            http_response_code(500);
            exit("Unable to save the preference.");
        }

        header("Location: products.php", true, 303);
        exit;
    }

    $message = "รูปแบบไม่ถูกต้อง";
}

$tableView = "normal";
if (isset($_COOKIE["table_view"]) && $_COOKIE["table_view"] === "compact") {
    $tableView = "compact";
}

$pageTitle = "ตั้งค่า";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<main>
    <h1>ตั้งค่าการแสดงผล</h1>
    <?php if ($message !== "") { ?>
        <p class="error"><?php echo escapeHtml($message); ?></p>
    <?php } ?>
    <form method="post" action="preferences.php">
        <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION["csrf_token"]); ?>">
        <label>
            รูปแบบตาราง
            <select name="table_view">
                <option value="normal"<?php echo $tableView === "normal" ? " selected" : ""; ?>>Normal</option>
                <option value="compact"<?php echo $tableView === "compact" ? " selected" : ""; ?>>Compact</option>
            </select>
        </label>
        <button type="submit">บันทึก</button>
    </form>
    <form method="post" action="preferences.php">
        <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION["csrf_token"]); ?>">
        <button type="submit" name="reset" value="yes">คืนค่าเริ่มต้น</button>
    </form>
</main>
<?php
require __DIR__ . "/includes/footer.php";
