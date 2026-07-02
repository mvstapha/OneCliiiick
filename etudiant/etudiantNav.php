<nav class="nav">
  <a href="http://localhost/ALL_PROJECTS/Library" class="nav-logo">OneCliiick<sup>®</sup></a>
  <div class="nav-right">
    <a href="http://localhost/ALL_PROJECTS/Library" class="nav-link">Home</a>
    <a href="http://localhost/ALL_PROJECTS/Library/etudiant/livres/livre.php" class="nav-link">Explore Books</a>
    <a href="http://localhost/ALL_PROJECTS/Library/etudiant/mesPrets/prets.php" class="nav-link">My Borrows</a>
    <div class="nav-divider"></div>

    <a href="http://localhost/ALL_PROJECTS/Library/etudiant/profile/myprofile.php" class="nav-avatar">
      <?php if (!empty($_SESSION["user"]["ProfilePhoto"])): ?>
        <?php
          $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($_SESSION["user"]["ProfilePhoto"]);
          $src  = 'data:' . $mime . ';base64,' . base64_encode($_SESSION["user"]["ProfilePhoto"]);
        ?>
        <img src="<?= $src ?>" alt="Profile" style="width:34px;height:34px;border-radius:50%;object-fit:cover;display:block;">
      <?php else: ?>
        <?= strtoupper(substr($_SESSION["user"]["PrenomEtd"], 0, 1) . substr($_SESSION["user"]["NomEtd"], 0, 1)) ?>
      <?php endif; ?>
    </a>
    <div class="nav-divider"></div>
    <a href="http://localhost/ALL_PROJECTS/Library/logout.php" class="nav-link logout" onclick="return confirm('Are You Sure To Log Out?')">Log Out</a>
    

  </div>
</nav>