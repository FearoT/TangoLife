<?php require_once 'inc/config.php'; ?>
<?php require_once 'inc/header.php'; ?>
<?php require_once 'inc/navbar.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-12 text-center">
            <h1 class="display-4 fw-bold text-primary">🎵 TangoLife</h1>
            <p class="lead">Milonga Organizasyonlarını Kolaylaştırın, Dansı Takip Edin</p>
            <img src="images/tango-hero.jpg" class="img-fluid rounded shadow mb-4" alt="Tango" style="max-height: 400px;">
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h3>Bugün ve Yaklaşan Milongalar</h3>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM milongalar WHERE milonga_gun > NOW() ORDER BY milonga_gun ASC LIMIT 3");
                    while($row = $stmt->fetch()):
                    ?>
                    <div class="border p-3 mb-3 rounded">
                        <h5><?= htmlspecialchars($row['milonga_isim']) ?></h5>
                        <p><strong><?= $row['milonga_konum'] ?></strong> | <?= date('d.m.Y H:i', strtotime($row['milonga_gun'])) ?></p>
                        <p>Fiyat: <strong><?= number_format($row['milonga_fiyat'], 2) ?> ₺</strong></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h3>TangoLife Nedir?</h3>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">QR kod ile hızlı katılım</li>
                        <li class="list-group-item">Katılım istatistikleri (yaş, cinsiyet, deneyim)</li>
                        <li class="list-group-item">Dansçıların kişisel takip paneli</li>
                        <li class="list-group-item">Organizatör paneli</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>