<?php
$host = "localhost";
$db   = "inventory_db";
$user = "root";
$pass = "9D30TIJ0YKvLlYd"; 
try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  echo "DB Connection failed: " . htmlspecialchars($e->getMessage());
  exit;
}