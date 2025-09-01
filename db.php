<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hub"; // doğru veritabanı adı

$conn = new mysqli($host, $username, $password, $database);

// Hata varsa durdur
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}
?>
