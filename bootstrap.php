<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/Config.php";

if (!function_exists("app_redirect")) {
    function app_redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}

if (!function_exists("redirect_with_message")) {
    function redirect_with_message($path, $type, $message)
    {
        $query = http_build_query([
            "type" => $type,
            "message" => $message
        ]);
        app_redirect($path . "?" . $query);
    }
}

if (!function_exists("ensure_logged_in")) {
    function ensure_logged_in()
    {
        if (empty($_SESSION["user_id"])) {
            redirect_with_message("Login.php", "warning", "Silakan login terlebih dahulu");
        }
    }
}

if (!function_exists("e")) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }
}

if (!function_exists("csrf_token")) {
    function csrf_token()
    {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf_token"];
    }
}

if (!function_exists("verify_csrf_or_die")) {
    function verify_csrf_or_die($token, $redirectPath = "Index.php")
    {
        if (
            empty($token) ||
            empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            redirect_with_message($redirectPath, "error", "Token keamanan tidak valid");
        }
    }
}
?>
