<?php
header('Content-Type: application/json');

// IP (con proxy: toma X-Forwarded-For si existe; si no, REMOTE_ADDR)
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'miapp';
$user = getenv('DB_USER') ?: 'miappuser';
$pass = getenv('DB_PASS') ?: 'miapppass';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);

  $pdo->exec("CREATE TABLE IF NOT EXISTS visitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(60),
    user_agent TEXT,
    fecha DATETIME
  )");

  $stmt = $pdo->prepare("INSERT INTO visitas (ip, user_agent, fecha) VALUES (?, ?, ?)");
  $stmt->execute([$ip, $ua, date('Y-m-d H:i:s')]);

  echo json_encode(["ok" => true]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(["ok" => false]);
}
