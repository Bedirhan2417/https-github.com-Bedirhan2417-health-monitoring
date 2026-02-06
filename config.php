<?php
// Railway (production) ortam değişkenlerini kontrol et
// Local'de (XAMPP) eski ayarlarla çalışmaya devam eder
$servername = getenv('MYSQL_HOST') ?: "localhost";
$username   = getenv('MYSQL_USER') ?: "root";
$password   = getenv('MYSQL_PASSWORD') ?: "";
$dbname     = getenv('MYSQL_DATABASE') ?: "health_monitoring";
$port       = getenv('MYSQL_PORT') ?: 3306;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// UTF-8 karakter seti
$conn->set_charset("utf8mb4");
?>
