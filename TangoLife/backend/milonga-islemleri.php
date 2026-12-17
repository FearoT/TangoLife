<?php
require_once '../inc/config.php';
require_once '../vendor/phpqrcode/qrlib.php';   // QR kütüphanesini buraya ekle

if (!isLoggedIn()) redirect('../giris.php');

$user = getCurrentUser();

if (isset($_POST['ekle'])) {
    $isim   = $_POST['milonga_isim'];
    $konum  = $_POST['milonga_konum'];
    $gun    = $_POST['milonga_gun'];
    $fiyat  = $_POST['milonga_fiyat'];

    try {
        $stmt = $pdo->prepare("INSERT INTO milongalar (milonga_isim, milonga_konum, milonga_organizator_id, milonga_gun, milonga_fiyat) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$isim, $konum, $user['id_kullanici'], $gun, $fiyat]);
        
        $milonga_id = $pdo->lastInsertId();

        // QR Kod oluştur
        $qr_data = "https://tango-life.local/katil.php?milonga_id=" . $milonga_id; // Gerçek domain ile değiştir
        $qr_file = "../uploads/qr_" . $milonga_id . ".png";
        
        QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 8);

        // Veritabanına QR yolunu kaydet
        $pdo->prepare("UPDATE milongalar SET qr_code = ? WHERE id_milonga = ?")
             ->execute([$qr_file, $milonga_id]);

        echo "<script>alert('Milonga başarıyla oluşturuldu!'); window.location='../admin/milongalarim.php';</script>";
    } catch(Exception $e) {
        echo "Hata: " . $e->getMessage();
    }
}
?>