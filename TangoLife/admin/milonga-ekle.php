<?php 
require_once '../inc/config.php'; 
$user = getCurrentUser();
if (!isLoggedIn() || $user['rol'] == 'dansci') redirect('../index.php');

require_once '../inc/header.php'; 
require_once '../inc/navbar.php'; 
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h4>Yeni Milonga Oluştur</h4>
        </div>
        <div class="card-body">
            <form action="../backend/milonga-islemleri.php" method="POST">
                <div class="mb-3">
                    <label>Milonga İsmi</label>
                    <input type="text" name="milonga_isim" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Konum</label>
                    <input type="text" name="milonga_konum" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>Tarih ve Saat</label>
                        <input type="datetime-local" name="milonga_gun" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Fiyat (₺)</label>
                        <input type="number" step="0.01" name="milonga_fiyat" class="form-control" required>
                    </div>
                </div>
                <button type="submit" name="ekle" class="btn btn-success mt-4">Milonga Oluştur ve QR Kod Üret</button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../inc/footer.php'; ?>