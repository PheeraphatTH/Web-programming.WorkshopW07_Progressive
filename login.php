<?php
require_once __DIR__ . "/includes/bootstrap.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validCsrf($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        $message = "คำขอไม่ถูกต้อง";
    } elseif (
        !isset($_POST["username"], $_POST["password"])
        || !is_string($_POST["username"])
        || !is_string($_POST["password"])
    ) {
        $message = "กรุณากรอกข้อมูลให้ครบ";
    } else {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];

        if ($username === "" || $password === "") {
            $message = "กรุณากรอกข้อมูลให้ครบ";
        } else {
            $accounts = require __DIR__ . "/data/accounts.php";

            if (isset($accounts[$username]) && password_verify($password, $accounts[$username])) {
                if (!session_regenerate_id(true)) {
                    error_log("Unable to regenerate the session ID after login.");
                    http_response_code(500);
                    exit("Session error.");
                }

                $_SESSION["user_id"] = 101;
                $_SESSION["user"] = $username;
                $_SESSION["username"] = $username;
                $_SESSION["display_name"] = $username;
                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                header("Location: index.php", true, 303);
                exit;
            }

            $message = "Username หรือ Password ไม่ถูกต้อง";
        }
    }
}

$pageTitle = "เข้าสู่ระบบ";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<main>
    <h1>เข้าสู่ระบบ</h1>
    <?php if ($message !== "") { ?>
        <p class="notice"><?php echo escapeHtml($message); ?></p>
    <?php } ?>
    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?php echo escapeHtml(csrfToken()); ?>">
        <label>
            Username
            <input name="username" required>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <button type="button" id="fill-test-account">กรอกบัญชีทดสอบ</button>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>
</main>
<script>
document.getElementById("fill-test-account").addEventListener("click", function () {
    document.querySelector('input[name="username"]').value = "student";
    document.querySelector('input[name="password"]').value = "Demo@123";
});
</script>
<?php
require __DIR__ . "/includes/footer.php";
