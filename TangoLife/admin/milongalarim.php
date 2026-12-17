<?php 
require_once '../inc/config.php'; 
$user = getCurrentUser();
if (!isLoggedIn() || $user['rol'] == 'dansci') redirect('../index.php');

require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
?>

<div class="container mt-5">
    <h2>Milongalarım</h2>
    <a href="milonga-ekle.php" class="btn btn-success mb-3">+ Yeni Milonga Ekle</a>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Milonga Adı</th>
                <th>Konum</th>
                <th>Tarih</th>
                <th>Fiyat</th>
                <th>QR Kod</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM milongalar WHERE milonga_organizator_id = ? ORDER BY milonga_gun DESC");
            $stmt->execute([$user['id_kullanici']]);
            while($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['milonga_isim']) ?></td>
                <td><?= htmlspecialchars($row['milonga_konum']) ?></td>
                <td><?= date('d.m.Y H:i', strtotime($row['milonga_gun'])) ?></td>
                <td><?= number_format($row['milonga_fiyat'], 2) ?> ₺</td>
                <td>
                    <?php if($row['qr_code']): ?>
                        <img src="<?= $row['qr_code'] ?>" width="80" alt="QR">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="qr-onayla.php?milonga_id=<?= $row['id_milonga'] ?>" class="btn btn-sm btn-primary">Onaylar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../inc/footer.php'; ?>