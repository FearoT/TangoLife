<?php require_once 'inc/config.php'; ?>
<?php require_once 'inc/header.php'; ?>
<?php require_once 'inc/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Kayıt Ol</h4>
                </div>
                <div class="card-body">
                    <form action="backend/register.php" method="POST">
                        <div class="mb-3">
                            <label>Ad Soyad</label>
                            <input type="text" name="ad_soyad" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>E-posta</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Şifre</label>
                            <input type="password" name="sifre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Şifre Tekrar</label>
                            <input type="password" name="sifre2" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Yaş</label>
                                <input type="number" name="yas" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Cinsiyet</label>
                                <select name="cinsiyet" class="form-select">
                                    <option value="Erkek">Erkek</option>
                                    <option value="Kadın">Kadın</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>Ülke</label>
                                <input type="text" name="ulke" class="form-control" value="Türkiye">
                            </div>
                            <div class="col-md-6">
                                <label>Dans Yılı</label>
                                <input type="number" name="dans_yili" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label>Rol</label>
                            <select name="rol" class="form-select" required>
                                <option value="dansci">Dansçı</option>
                                <option value="organizator">Organizatör</option>
                                <option value="yardimci">Organizatör Yardımcısı</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Kayıt Ol</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>