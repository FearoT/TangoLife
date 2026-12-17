<?php 
require_once '../inc/config.php'; 
if (!isLoggedIn() || !in_array($user = getCurrentUser()['rol'], ['organizator', 'yardimci'])) {
    redirect('../index.php');
}
require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
?>

<div class="container mt-5">
    <h2>Hoş geldiniz, <?= htmlspecialchars($user['ad_soyad']) ?> 👋</h2>
    <p>Rolünüz: <strong><?= ucfirst($user['rol']) ?></strong></p>

    <div class="row mt-4">
        <div class="col-md-4">
            <a href="milonga-ekle.php" class="btn btn-success btn-lg w-100 mb-3">
                <i class="fas fa-plus"></i> Yeni Milonga Oluştur
            </a>
        </div>
        <div class="col-md-4">
            <a href="milongalarim.php" class="btn btn-primary btn-lg w-100 mb-3">
                Milongalarım
            </a>
        </div>
        <div class="col-md-4">
            <a href="tablo.php" class="btn btn-info btn-lg w-100 mb-3">
                Katılım Tablosu
            </a>
        </div>
    </div>

    <?php if($user['rol'] == 'organizator'): ?>
    <div class="mt-4">
        <a href="yardimci-panel.php" class="btn btn-warning">Yardımcı Yönetimi</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../inc/footer.php'; ?>