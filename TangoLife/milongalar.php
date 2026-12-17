<?php require_once 'inc/config.php'; ?>
<?php require_once 'inc/header.php'; ?>
<?php require_once 'inc/navbar.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Milongalar</h2>
    
    <!-- Arama ve Filtre -->
    <div class="row mb-4">
        <div class="col-md-6">
            <input type="text" id="search" class="form-control" placeholder="Milonga ara...">
        </div>
    </div>

    <div class="row" id="milonga-list">
        <?php
        $stmt = $pdo->query("SELECT m.*, k.ad_soyad as organizator_adi 
                            FROM milongalar m 
                            JOIN kullanicilar k ON m.milonga_organizator_id = k.id_kullanici 
                            ORDER BY m.milonga_gun ASC");
        
        while($row = $stmt->fetch()):
        ?>
        <div class="col-md-6 col-lg-4 mb-4 milonga-card">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['milonga_isim']) ?></h5>
                    <p class="card-text">
                        <strong>📍 <?= htmlspecialchars($row['milonga_konum']) ?></strong><br>
                        <strong>🕒 <?= date('d.m.Y H:i', strtotime($row['milonga_gun'])) ?></strong><br>
                        <strong>Fiyat: <?= number_format($row['milonga_fiyat'], 2) ?> ₺</strong>
                    </p>
                    <small>Organizatör: <?= htmlspecialchars($row['organizator_adi']) ?></small>
                </div>
                <div class="card-footer">
                    <?php if(isLoggedIn()): ?>
                        <a href="#" class="btn btn-sm btn-primary" onclick="katil(<?= $row['id_milonga'] ?>)">QR ile Katıl</a>
                    <?php else: ?>
                        <a href="giris.php" class="btn btn-sm btn-outline-primary">Giriş Yaparak Katıl</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function katil(milongaId) {
    alert("QR Kod okutma simülasyonu. Gerçek projede QR tarayıcı açılacak.");
    // İleride qr-islemleri.php'ye yönlendirme yapılacak
    window.location.href = `backend/qr-islemleri.php?milonga_id=${milongaId}`;
}
</script>

<?php require_once 'inc/footer.php'; ?>