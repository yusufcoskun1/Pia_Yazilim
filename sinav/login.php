<?php
// DOSYA: login.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad_soyad = trim($_POST['ad_soyad']);
    $tc_kimlik = trim($_POST['tc_no']);

    // 1. KONTROL: Kullanıcı durumu
    $stmt = $pdo->prepare("SELECT status FROM user_sessions WHERE tc_kimlik = ?");
    $stmt->execute([$tc_kimlik]);
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        if ($existingUser['status'] == 'COMPLETED' || $existingUser['status'] == 'VIOLATION') {
            die("<h1>Hata</h1><p>Bu TC Kimlik numarası ile sınav zaten tamamlanmış veya iptal edilmiştir.</p><a href='index.php'>Geri Dön</a>");
        }
        $_SESSION['user_tc'] = $tc_kimlik;
        $_SESSION['user_name'] = $ad_soyad;
        header("Location: exam.php");
        exit;
    }

    // 2. SORU SEÇİMİ
    $exam_rules = [
        ['topic' => 'Vocabulary (IT)', 'level' => 'B1',  'amount' => 3],
        ['topic' => 'Vocabulary (IT)', 'level' => 'B1+', 'amount' => 3],
        ['topic' => 'Vocabulary (IT)', 'level' => 'B2',  'amount' => 3],
        ['topic' => 'Grammar',    'level' => 'B1',  'amount' => 2],
        ['topic' => 'Grammar',    'level' => 'B1+', 'amount' => 2],
        ['topic' => 'Grammar',    'level' => 'B2',  'amount' => 2],
        ['topic' => 'Reading',    'level' => 'B1',  'amount' => 2],
        ['topic' => 'Reading',    'level' => 'B1+', 'amount' => 2],
        ['topic' => 'Reading',    'level' => 'B2',  'amount' => 2],
    ];

    $selected_ids = [];

    foreach ($exam_rules as $rule) {
        // HATA ÇÖZÜMÜ: LIMIT sayısını doğrudan sorgu metnine yazıyoruz (Integer Casting).
        // Bu yöntem PDO'nun 'tırnak' hatasını %100 engeller.
        $limitSayisi = (int)$rule['amount']; 
        
        $sql = "SELECT id FROM questions WHERE topic = :topic AND level = :lvl ORDER BY RAND() LIMIT $limitSayisi";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':topic', $rule['topic']);
        $stmt->bindValue(':lvl',   $rule['level']);
        
        // DİKKAT: execute() içi TAMAMEN BOŞ.
        $stmt->execute();
        
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $selected_ids = array_merge($selected_ids, $ids);
    }

    shuffle($selected_ids);
    
    // Eğer soru yoksa boş JSON döner, bu hata vermez ama sınav boş gelir.
    $json_ids = json_encode($selected_ids);

    // 3. OTURUM KAYDI
    $insertSql = "INSERT INTO user_sessions (tc_kimlik, ad_soyad, start_time, status, selected_questions_json) 
                  VALUES (?, ?, NOW(), 'IN_PROGRESS', ?)";
    $stmt = $pdo->prepare($insertSql);
    
    try {
        $stmt->execute([$tc_kimlik, $ad_soyad, $json_ids]);
        
        $_SESSION['user_tc'] = $tc_kimlik;
        $_SESSION['user_name'] = $ad_soyad;
        
        header("Location: exam.php");
        exit;
    } catch (PDOException $e) {
        die("Kayıt hatası: " . $e->getMessage());
    }

} else {
    header("Location: index.php");
    exit;
}
?>