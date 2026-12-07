<?php
require_once __DIR__ . "/db.php";

function require_login(): void {
    if (empty($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function is_logged_in(): bool {
    return !empty($_SESSION["user_id"]);
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function csrf_token(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function verify_csrf(): void {
    $submitted = $_POST["csrf_token"] ?? "";
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        exit("Your form session could not be verified. Please go back and try again.");
    }
}
?>