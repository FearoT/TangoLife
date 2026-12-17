<?php 
require_once '../inc/config.php'; 
$user = getCurrentUser();
if (!isLoggedIn() || $user['rol'] == 'dansci') redirect('../index.php');

require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
$milonga_id = $_GET['milonga_id'] ?? 0;
?>

<div class="container mt-5">
    <h3>QR Onaylama - Milonga <?= $milonga_id ?></h3>

    <table class="table">
        <thead>
            <tr>
                <th>Dansçı</th>
                <th>Tarih</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->prepare("SELECT k.*, ku.ad_soyad 
                                  FROM katilimlar k 
                                  JOIN kullanicilar ku ON k.kullanici_id = ku.id_kullanici 
                                  WHERE k.milonga_id = ?");
            $stmt->execute([$milonga_id]);
            while($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['ad_soyad']) ?></td>
                <td><?= date('d.m.Y H:i', strtotime($row['onay_tarihi'] ?? 'NOW')) ?></td>
                <td><?= $row['onaylandi'] ? 'Onaylandı' : 'Bekliyor' ?></td>
                <td>
                    <?php if(!$row['onaylandi']): ?>
                        <a href="../backend/qr-islemleri.php?onayla=1&katilim_id=<?= $row['id_katilim'] ?>" class="btn btn-success btn-sm">Onayla</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../inc/footer.php'; ?>