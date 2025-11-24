<?php
// DOSYA: submit.php
session_start();
require 'db.php';

if (!isset($_SESSION['user_tc']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$tc_kimlik = $_SESSION['user_tc'];
$ad_soyad = $_SESSION['user_name'];
$gelen_cevaplar = $_POST['cevaplar'] ?? [];
$ihlal_durumu = $_POST['security_violation'] ?? "0";

// Eğer ihlal varsa direkt kaydet
if ($ihlal_durumu == "1") {
    $stmt = $pdo->prepare("UPDATE user_sessions SET status = 'VIOLATION', finish_time = NOW() WHERE tc_kimlik = ?");
    $stmt->execute([$tc_kimlik]);
    
    session_destroy();
    die("<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
         <div class='sinav-kutusu' style='text-align:center; color:#d63031;'>
         <h2>Sınav İptal Edildi</h2>
         <p>Çok fazla güvenlik ihlali (sekme değiştirme) tespit edildiği için sınavınız geçersiz sayılmıştır.</p>
         <a href='index.php' class='custom-btn'>Çıkış</a>
         </div></body></html>");
}

// Normal hesaplama
$dogru_sayisi = 0;
$toplam_soru = count($gelen_cevaplar);

if (!empty($gelen_cevaplar)) {
    foreach ($gelen_cevaplar as $soru_id => $user_cevap) {
        // Doğru cevabı veritabanından çek
        $stmt = $pdo->prepare("SELECT correct_answer FROM questions WHERE id = ?");
        $stmt->execute([$soru_id]);
        $dogru_cevap = $stmt->fetchColumn();

        if ($dogru_cevap === $user_cevap) {
            $dogru_sayisi++;
        }
    }
}

// Sonucu Kaydet
$updateSql = "UPDATE user_sessions 
              SET score = ?, finish_time = NOW(), status = 'COMPLETED' 
              WHERE tc_kimlik = ? AND status = 'IN_PROGRESS'";

$stmt = $pdo->prepare($updateSql);
$stmt->execute([$dogru_sayisi, $tc_kimlik]);

session_destroy();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sınav Sonucu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body oncontextmenu="return false;">

    <div class="logo-container">
        <img src="logo.png" alt="Logo" class="site-logo">
    </div>
    
    <div class="sinav-kutusu" style="text-align: center;">
        <h2 style="color: #00b894;">Tebrikler, Sınav Tamamlandı!</h2>
        <p class="aciklama">Sayın <strong><?php echo htmlspecialchars($ad_soyad); ?></strong>,</p>
        
        <div style="font-size: 3rem; margin: 30px 0; color: #463e66; font-weight: bold;">
            <?php echo $dogru_sayisi; ?>
        </div>
        <p>Doğru Cevap</p>

        <div id="db-status" style="margin-top: 20px; padding: 15px; background: #e6fffa; border: 1px solid #00b894; border-radius: 10px; color: #00b894;">
            Sonucunuz sistemimize kaydedilmiştir.
        </div>
        
        <a href="index.php" class="custom-btn" style="margin-top:30px;">Ana Sayfaya Dön</a>
    </div>

</body>
</html>