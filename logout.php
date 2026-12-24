<?php
require_once __DIR__ . "/includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !validCsrf($_POST["csrf_token"] ?? null)) {
    http_response_code(400);
    exit("Invalid request.");
}

$cookieParams = session_get_cookie_params();
$_SESSION = array();

$sessionCookieCleared = setcookie(session_name(), "", array(
    "expires" => time() - 3600,
    "path" => $cookieParams["path"],
    "domain" => $cookieParams["domain"],
    "secure" => $cookieParams["secure"],
    "httponly" => $cookieParams["httponly"],
    "samesite" => $cookieParams["samesite"]
));

if (!$sessionCookieCleared) {
    error_log("Unable to clear the session cookie during logout.");
    http_response_code(500);
    exit("Unable to log out.");
}

if (!session_destroy()) {
    error_log("Unable to destroy the session during logout.");
    http_response_code(500);
    exit("Unable to log out.");
}

header("Location: login.php", true, 303);
exit;
