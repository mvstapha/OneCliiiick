<?php
require("../studentAuth.php");
require("../../config/db.php");

$search = $_GET["search"] ?? '';
$theme  = $_GET["theme"]  ?? '';

function getLivres($search = '', $theme = '') {
  global $cnx;

  $sql = "
    SELECT
      l.NumLivre,
      l.TitreLivre,
      a.NomAuteur,
      t.IntituleTheme,
      l.AnneeEdition,
      l.Photo
    FROM livre l
    JOIN auteur a ON l.NumAuteur = a.NumAuteur
    JOIN theme t  ON l.NumTheme  = t.NumTheme
  ";

  $params = [];
  $where  = [];

  if (!empty($search)) {
    $where[]  = "(l.TitreLivre LIKE ? OR a.NomAuteur LIKE ? OR t.IntituleTheme LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
  }

  if (!empty($theme)) {
    $where[]  = "t.IntituleTheme = ?";
    $params[] = $theme;
  }

  if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
  }

  $sql .= " ORDER BY l.TitreLivre ASC";

  $request = $cnx->prepare($sql);
  $request->execute($params);
  return $request->fetchAll(PDO::FETCH_NUM);
}

function getThemes() {
  global $cnx;
  $request = $cnx->prepare("SELECT DISTINCT IntituleTheme FROM theme ORDER BY IntituleTheme ASC");
  $request->execute();
  return $request->fetchAll(PDO::FETCH_COLUMN);
}

$TousLivres = getLivres($search, $theme);
$themes     = getThemes();
$total      = count($TousLivres);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Books — OneCliiick</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/etudiantStyle.css">
</head>
<body>

<?php require("../etudiantNav.php"); ?>

<div class="page" style="padding-top: 80px;">

  <!-- TOP BAR -->
  <div class="top-bar">
    <div class="top-bar-left">
      <p class="page-label">Library</p>
      <h1 class="page-h1">Explore <span>Books</span></h1>
      <p class="result-count">
        <strong><?= $total ?></strong> book<?= $total !== 1 ? 's' : '' ?> available
        <?php if (!empty($search)): ?>
          — results for "<strong><?= htmlspecialchars($search) ?></strong>"
        <?php endif; ?>
        <?php if (!empty($theme)): ?>
          in <strong><?= htmlspecialchars($theme) ?></strong>
        <?php endif; ?>
      </p>
    </div>

    <form method="GET" action="" class="search-form">
      <?php if (!empty($theme)): ?>
        <input type="hidden" name="theme" value="<?= htmlspecialchars($theme) ?>">
      <?php endif; ?>
      <input
        type="text"
        name="search"
        class="search-input"
        placeholder="Title, author, category..."
        value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="search-btn">Search</button>
    </form>
  </div>

  <!-- FILTER CHIPS -->
  <div class="filters-row">
    <span class="filter-label">Category</span>
    <a href="livre.php<?= !empty($search) ? '?search='.urlencode($search) : '' ?>"
       class="chip <?= empty($theme) ? 'active' : '' ?>">All</a>
    <?php foreach ($themes as $t): ?>
      <?php
        $url = 'livre.php?theme=' . urlencode($t); /* urlencode() => USED TO CONVERT this url text TO this%url%text */
        if (!empty($search)) $url .= '&search=' . urlencode($search);
        $active = ($theme === $t) ? 'active' : '';
      ?>
      <a href="<?= $url ?>" class="chip <?= $active ?>"><?= htmlspecialchars($t) ?></a>
    <?php endforeach; ?>
  </div>

  <!-- BOOK GRID -->
  <?php if (empty($TousLivres)): ?>

    <div class="empty-state">
      <img src="../../assets/img/nobook2.jpeg" alt="" class="nobookimg">
      <div class="empty-state-num">X X</div>
      <div class="empty-state-title">No books found</div>
      <div class="empty-state-sub">Try a different search term or browse all categories.</div>
      <a href="livre.php" class="empty-state-link">Clear filters →</a>
    </div>

  <?php else: ?>

    <div class="books-grid">
      <?php foreach ($TousLivres as $livre): ?>
        <?php
          $numLivre    = $livre[0];
          $titre       = $livre[1];
          $auteur      = $livre[2];
          $theme_name  = $livre[3];
          $annee       = $livre[4];
          $photo       = $livre[5];
        ?>
        <div class="book-cell">

          <div class="book-cover-wrap">
            <?php if (!empty($photo)): ?>
              <?php
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->buffer($photo);
              ?>
              <img
                class="book-cover"
                src="data:<?= $mime ?>;base64,<?= base64_encode($photo) ?>"
                alt="<?= htmlspecialchars($titre) ?>">
            <?php else: ?>
              <div class="book-cover-placeholder">No cover</div>
            <?php endif; ?>

            <div class="borrow-overlay">
              <a href="confirmBorrow.php?id=<?= $numLivre ?>">Borrow +</a>
            </div>
          </div>

          <div class="book-theme"><?= htmlspecialchars($theme_name) ?></div>
          <div class="book-title"><?= htmlspecialchars($titre) ?></div>
          <div class="book-author"><?= htmlspecialchars($auteur) ?></div>
          <div class="book-year"><?= htmlspecialchars($annee) ?></div>

          <a href="confirmBorrow.php?id=<?= $numLivre ?>" class="borrow-btn">Borrow →</a>

        </div>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>

</div>

</body>
</html>