<?php require_once 'inc/config.php'; ?>
<?php require_once 'inc/header.php'; ?>
<?php require_once 'inc/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Giriş Yap</h4>
                </div>
                <div class="card-body">
                    <form action="backend/login.php" method="POST">
                        <div class="mb-3">
                            <label>E-posta</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Şifre</label>
                            <input type="password" name="sifre" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Giriş Yap</button>
                    </form>
                    <div class="text-center mt-3">
                        Hesabın yok mu? <a href="kayit.php">Kayıt Ol</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>