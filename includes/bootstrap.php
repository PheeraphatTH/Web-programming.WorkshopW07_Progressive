<?php
$scriptPath = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "/");
$scriptDirectory = rtrim(dirname($scriptPath), "/");
define("APP_BASE_PATH", $scriptDirectory === "" ? "/" : $scriptDirectory . "/");

if (session_status() === PHP_SESSION_NONE) {
    $sessionStarted = session_start(array(
        "use_strict_mode" => 1,
        "use_only_cookies" => 1,
        "cookie_path" => APP_BASE_PATH,
        "cookie_httponly" => true,
        "cookie_secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "cookie_samesite" => "Lax"
    ));

    if (!$sessionStarted) {
        error_log("Unable to start the session.");
        http_response_code(500);
        exit("Unable to start the session.");
    }
}

require_once __DIR__ . "/functions.php";

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function validCsrfToken()
{
    if (
        !isset($_SESSION["csrf_token"], $_POST["csrf_token"])
        || !is_string($_SESSION["csrf_token"])
        || !is_string($_POST["csrf_token"])
    ) {
        return false;
    }

    return hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}
