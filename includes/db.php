<?php
$host = getenv("DB_HOST") ?: "mysql-3460cc7c-alphonseandre146-6a04.a.aivencloud.com";
$port = getenv("DB_PORT") ?: "17943";
$dbname = getenv("DB_NAME") ?: "ctrl+alt+repairs_db";
$username = getenv("DB_USER") ?: "avnadmin";
$password = getenv("DB_PASSWORD") ?: "AVNS_eGrdE1E4wTNxqA65FrE"; // Default XAMPP setup. Change this if your MySQL root account has a password.

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ] + (in_array($host,["localhost","127.0.0.1"],true) ? [] : [PDO::MYSQL_ATTR_SSL_CA => __DIR__."/ca.pem", PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true])
    );
} catch (PDOException $e) {
    error_log("Ctrl+Alt+Repairs database connection error: " . $e->getMessage());
    http_response_code(500);
    exit("The website is temporarily unable to connect to its database.");
}

if (session_status() === PHP_SESSION_NONE) {
    $secureCookie = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "secure" => $secureCookie,
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}
?>