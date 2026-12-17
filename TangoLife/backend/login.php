<?php
require_once '../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $sifre = $_POST['sifre'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM kullanicilar WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($sifre, $user['sifre'])) {
            $_SESSION['user_id'] = $user['id_kullanici'];
            $_SESSION['user_rol'] = $user['rol'];
            
            // Role göre yönlendirme
            if ($user['rol'] == 'dansci') {
                redirect('../dansci/tablom.php');
            } else {
                redirect('../admin/panel.php');
            }
        } else {
            echo "<script>alert('E-posta veya şifre hatalı!'); history.back();</script>";
        }
    } catch(PDOException $e) {
        echo "Hata: " . $e->getMessage();
    }
}
?>