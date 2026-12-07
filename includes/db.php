<?php

$dbHost = getenv("DB_HOST") ?: "mysql-3460cc7c-alphonseandre146-6a04.a.aivencloud.com";
$dbPort = getenv("DB_PORT") ?: "17943";
$dbName = getenv("DB_NAME") ?: "ctrl+alt+repairs_db";
$dbUsername = getenv("DB_USER") ?: "avnadmin";
$dbPassword = getenv("DB_PASSWORD") ?: "AVNS_eGrdE1E4wTNxqA65FrE";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

if ($dbHost !== "localhost" && $dbHost !== "127.0.0.1") {
    $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . "/ca.pem";
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUsername,
        $dbPassword,
        $options
    );
} catch (PDOException $e) {
    error_log("Ctrl+Alt+Repairs database error: " . $e->getMessage());
    http_response_code(500);
    exit("Sorry! Ctrl+Alt+Repairs couldn't connect to the database.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>