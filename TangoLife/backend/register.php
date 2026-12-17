<?php
require_once '../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $ad_soyad  = trim($_POST['ad_soyad'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $sifre     = $_POST['sifre'] ?? '';
    $sifre2    = $_POST['sifre2'] ?? '';
    $rol       = $_POST['rol'] ?? '';

    if (empty($ad_soyad) || empty($email) || empty($sifre) || empty($sifre2) || empty($rol)) {
        echo "<script>alert('Lütfen tüm zorunlu alanları doldurun!'); history.back();</script>";
        exit;
    }

    if ($sifre !== $sifre2) {
        echo "<script>alert('Şifreler eşleşmiyor!'); history.back();</script>";
        exit;
    }

    $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO kullanicilar 
            (ad_soyad, email, sifre, rol, cinsiyet, yas, ulke, dans_yili) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([$ad_soyad, $email, $sifre_hash, $rol, 
                       $_POST['cinsiyet'] ?? null, 
                       $_POST['yas'] ?? null, 
                       $_POST['ulke'] ?? 'Türkiye', 
                       $_POST['dans_yili'] ?? null]);

        echo "<script>
            alert('Kayıt başarılı! Şimdi giriş yapabilirsiniz.');
            window.location='../giris.php';
        </script>";

    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "<script>alert('Bu e-posta adresi zaten kayıtlı!'); history.back();</script>";
        } else {
            echo "<script>alert('Hata oluştu: " . addslashes($e->getMessage()) . "'); history.back();</script>";
        }
    }
}
?>