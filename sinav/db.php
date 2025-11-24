<?php
// DOSYA: db.php
$host = 'localhost';
$dbname = 'pia_yazilim'; // Veritabanı adınız
$username = 'root';        // Varsayılan XAMPP kullanıcısı
$password = '';            // Varsayılan şifre (Boş)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>