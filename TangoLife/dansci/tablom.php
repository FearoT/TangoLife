<?php 
require_once '../inc/config.php'; 
$user = getCurrentUser();
if (!isLoggedIn() || $user['rol'] != 'dansci') redirect('../index.php');

require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
?>

<div class="container mt-5">
    <h2>Hoş geldin, <?= htmlspecialchars($user['ad_soyad']) ?> 👋</h2>
    <h4 class="mt-4">Katıldığım Milongalar</h4>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Milonga Adı</th>
                <th>Tarih</th>
                <th>Fiyat</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->prepare("SELECT m.*, k.onaylandi 
                                  FROM katilimlar k 
                                  JOIN milongalar m ON k.milonga_id = m.id_milonga 
                                  WHERE k.kullanici_id = ? 
                                  ORDER BY m.milonga_gun DESC");
            $stmt->execute([$user['id_kullanici']]);
            while($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['milonga_isim']) ?></td>
                <td><?= date('d.m.Y H:i', strtotime($row['milonga_gun'])) ?></td>
                <td><?= number_format($row['milonga_fiyat'], 2) ?> ₺</td>
                <td>
                    <?= $row['onaylandi'] ? '<span class="badge bg-success">Onaylandı</span>' : '<span class="badge bg-warning">Bekliyor</span>' ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../inc/footer.php'; ?>