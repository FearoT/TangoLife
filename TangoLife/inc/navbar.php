<?php 
$user = getCurrentUser();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">🎵 TangoLife</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Ana Sayfa</a></li>
        <li class="nav-item"><a class="nav-link" href="../milongalar.php">Milongalar</a></li>

        <?php if(isLoggedIn()): ?>
          <?php if($user['rol'] == 'dansci'): ?>
            <li class="nav-item"><a class="nav-link" href="../dansci/tablom.php">Tablom</a></li>
          <?php elseif($user['rol'] == 'organizator' || $user['rol'] == 'yardimci'): ?>
            <li class="nav-item"><a class="nav-link" href="../admin/panel.php">Panel</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Çıkış</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="../giris.php">Giriş Yap</a></li>
          <li class="nav-item"><a class="nav-link" href="../kayit.php">Kayıt Ol</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>