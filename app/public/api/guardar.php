<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'miapp';
$user = getenv('DB_USER') ?: 'miappuser';
$pass = getenv('DB_PASS') ?: 'miapppass';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);

  $pdo->exec("CREATE TABLE IF NOT EXISTS transferencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80),
    apellido VARCHAR(80),
    monto DECIMAL(12,2),
    cuenta VARCHAR(60),
    ip VARCHAR(60),
    fecha DATETIME
  )");

  $stmt = $pdo->prepare("INSERT INTO transferencias
    (nombre, apellido, monto, cuenta, ip, fecha)
    VALUES (?, ?, ?, ?, ?, ?)");

  $stmt->execute([
    $input["nombre"] ?? null,
    $input["apellido"] ?? null,
    $input["monto"] ?? null,
    $input["cuenta"] ?? null,
    $ip,
    date("Y-m-d H:i:s")
  ]);

  echo json_encode(["ok" => true]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(["ok" => false]);
}
