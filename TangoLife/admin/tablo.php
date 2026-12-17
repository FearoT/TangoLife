<?php 
require_once '../inc/config.php'; 
$user = getCurrentUser();
if (!isLoggedIn() || $user['rol'] == 'dansci') redirect('../index.php');

require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
?>

<div class="container mt-5">
    <h2>Katılım İstatistikleri</h2>

    <?php
    $stmt = $pdo->prepare("SELECT m.milonga_isim, COUNT(k.id_katilim) as katilim_sayisi,
                                  SUM(CASE WHEN ku.cinsiyet='Kadın' THEN 1 ELSE 0 END) as kadin,
                                  SUM(CASE WHEN ku.cinsiyet='Erkek' THEN 1 ELSE 0 END) as erkek
                           FROM milongalar m 
                           LEFT JOIN katilimlar k ON m.id_milonga = k.milonga_id 
                           LEFT JOIN kullanicilar ku ON k.kullanici_id = ku.id_kullanici
                           WHERE m.milonga_organizator_id = ?
                           GROUP BY m.id_milonga");
    $stmt->execute([$user['id_kullanici']]);
    ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Milonga</th>
                <th>Toplam Katılım</th>
                <th>Kadın</th>
                <th>Erkek</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch()): ?>
            <tr>
                <td><?= htmlspecialchars($row['milonga_isim']) ?></td>
                <td><strong><?= $row['katilim_sayisi'] ?></strong></td>
                <td><?= $row['kadin'] ?></td>
                <td><?= $row['erkek'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../inc/footer.php'; ?>