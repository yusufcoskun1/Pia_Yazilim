<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İngilizce Seviye Testi - Giriş</title>
    <link rel="stylesheet" href="style.css">
</head>
<body oncontextmenu="return false;" onselectstart="return false;">

    <div class="logo-container">
        <img src="logo.png" alt="Logo" class="site-logo">
    </div>

    <div class="sinav-kutusu">
        <h2>İngilizce Seviye Testi</h2>
        <p class="aciklama">Lütfen kimlik bilgilerinizi giriniz. "Sınava Başla" butonuna bastığınızda süreniz başlayacaktır.</p>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Adınız Soyadınız</label>
                <input type="text" name="ad_soyad" class="form-input" required placeholder="Örn: Ahmet Yılmaz">
            </div>

            <div class="form-group">
                <label>TC Kimlik No</label>
                <input type="text" name="tc_no" class="form-input" required placeholder="11 haneli numaranız" maxlength="11" pattern="\d{11}" title="Lütfen 11 haneli TC kimlik numarasını giriniz.">
            </div>

            <div class="btn-center-container">
                <button type="submit" class="custom-btn">Sınava Başla</button>
            </div>
        </form>
    </div>

</body>
</html>