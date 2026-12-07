<?php
require_once __DIR__.'/includes/functions.php'; header('Content-Type: application/json'); header('Cache-Control: no-store');
if(!is_logged_in()){http_response_code(401); echo '[]'; exit;}
$s=$pdo->prepare('SELECT id,service,status FROM service_requests WHERE user_id=? ORDER BY id DESC'); $s->execute([$_SESSION['user_id']]); echo json_encode($s->fetchAll(), JSON_INVALID_UTF8_SUBSTITUTE);
