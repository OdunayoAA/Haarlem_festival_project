<?php
$host = getenv('DB_HOST') ?: 'mysql';
$port = getenv('DB_PORT') ?: '3308';
$name = getenv('DB_NAME') ?: 'Haarlem_festival';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'secret123';

return [
  'dsn'  => "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
  'user' => $user,
  'pass' => $pass,
  'opts' => [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]
];
