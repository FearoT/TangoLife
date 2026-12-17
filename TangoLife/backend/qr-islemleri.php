<?php
require_once '../inc/config.php';

if (!isLoggedIn()) {
    redirect('../giris.php');
}

$user = getCurrentUser();

// Yeni katılım (Dansçı QR okutunca)
if (isset($_GET['milonga_id'])) {
    $milonga_id = (int)$_GET['milonga_id'];

    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO katilimlar (milonga_id, kullanici_id) VALUES (?, ?)");
        $stmt->execute([$milonga_id, $user['id_kullanici']]);
        
        echo "<script>
            alert('Katılım isteğiniz kaydedildi. Organizatör onayı bekleniyor.');
            window.location='../dansci/tablom.php';
        </script>";
    } catch(Exception $e) {
        echo "Hata: " . $e->getMessage();
    }
}

// Onaylama (Organizatör / Yardımcı)
if (isset($_GET['onayla']) && isset($_GET['katilim_id'])) {
    $katilim_id = (int)$_GET['katilim_id'];

    try {
        $stmt = $pdo->prepare("UPDATE katilimlar SET onaylandi = 1, onay_tarihi = NOW() WHERE id_katilim = ?");
        $stmt->execute([$katilim_id]);
        
        echo "<script>
            alert('Katılım onaylandı!');
            history.back();
        </script>";
    } catch(Exception $e) {
        echo "Hata: " . $e->getMessage();
    }
}
?>