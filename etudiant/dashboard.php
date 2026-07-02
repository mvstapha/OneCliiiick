<?php
require("studentAuth.php");
require("../config/db.php");

$studentId = $_SESSION["user"]["NumEtd"];

/* all borrows */
$sql = "SELECT * FROM pret WHERE NumEtd = ?";
$req = $cnx->prepare($sql);
$req->execute([$studentId]);
$rows = $req->fetchAll(PDO::FETCH_ASSOC);

/* stats */
$total = count($rows);
$approved = 0;
$returned = 0;
$pending = 0;
$rejected = 0;

foreach ($rows as $r) {
    if ($r['status'] == 'approved') $approved++;
    if ($r['status'] == 'returned') $returned++;
    if ($r['status'] == 'pending')  $pending++;
    if ($r['status'] == 'rejected')  $rejected++;
}

/*HISTORY */
$sql = "SELECT p.*, l.TitreLivre, l.Photo
        FROM pret p
        JOIN livre l ON p.NumLivre = l.NumLivre
        WHERE p.NumEtd = ?
        ORDER BY p.DatePret DESC";

$req = $cnx->prepare($sql);
$req->execute([$studentId]);
$history = $req->fetchAll(PDO::FETCH_ASSOC);

/* ── RECOMMENDED BOOKS ── */
$sql = "SELECT l.*, a.NomAuteur, t.IntituleTheme
        FROM livre l
        JOIN auteur a ON l.NumAuteur = a.NumAuteur
        JOIN theme t ON l.NumTheme = t.NumTheme
        ORDER BY RAND()";

$req = $cnx->prepare($sql);
$req->execute();
$books = $req->fetchAll(PDO::FETCH_ASSOC);

/* ── USER INFO ── */
$firstName = $_SESSION["user"]["PrenomEtd"];
$lastName  = $_SESSION["user"]["NomEtd"];
$email     = $_SESSION["user"]["Email"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — OneCliiick</title>

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/etudiantStyle.css">
</head>

<body>

<?php require("etudiantNav.php"); ?>

<div class="page">

  <!-- HERO -->
  <div class="hero-strip">
    <div>
      <p class="hero-label">Student Dashboard</p>

      <h1 class="hero-h1">
        Welcome back,<br>
        <span class="accent-word"><?= htmlspecialchars($firstName) ?></span>
      </h1>

      <p class="hero-sub">
        Manage your borrows, explore new books, track your activity.
      </p>
    </div>

    <div class="hero-meta">
      <div class="hero-meta-email"><?= htmlspecialchars($email) ?></div>
      <div class="hero-meta-name">
        <?= htmlspecialchars($firstName . ' ' . $lastName) ?>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-section">
    <p class="section-label">Activity Overview</p>

    <div class="stats-rail">

      <?php
        $safe = max($total, 1);

        $cells = [
          ['label'=>'Total',    'num'=>$total,    'cls'=>'c-total',    'pct'=>100],
          ['label'=>'Approved', 'num'=>$approved, 'cls'=>'c-approved', 'pct'=>round($approved/$safe*100)],
          ['label'=>'Returned', 'num'=>$returned, 'cls'=>'c-returned', 'pct'=>round($returned/$safe*100)],
          ['label'=>'Pending',  'num'=>$pending,  'cls'=>'c-pending',  'pct'=>round($pending/$safe*100)],
          ['label'=>'Rejected', 'num'=>$rejected, 'cls'=>'c-refused',  'pct'=>round($rejected/$safe*100)],
        ];
      ?>

      <?php foreach($cells as $c): ?>
        <div class="stat-cell">

          <div class="stat-icon <?= $c['cls'] ?>">
            <?= $c['label'] ?>
          </div>

          <div class="stat-num">
            <?= $c['num'] ?>
          </div>

          <div class="stat-desc">
            borrow<?= $c['num'] !== 1 ? 's' : '' ?>
          </div>

          <div class="stat-cell-bar <?= $c['cls'] ?>"
               style="width: <?= $c['pct'] ?>%">
          </div>

        </div>
      <?php endforeach; ?>

    </div>
  </div>

  <!-- BOOKS -->
  <div class="books-section">

    <div class="books-header">
      <p class="section-label">Recommended for You</p>
      <a href="browseBooks.php" class="browse-link">Browse all →</a>
    </div>

    <?php
      $feature = $books[0] ?? null;
      $rest    = array_slice($books, 1, 7);
    ?>

    <div class="books-magazine">

      <!-- FEATURE -->
      <?php if ($feature): ?>
      <div class="book-feature">

        <?php if (!empty($feature['Photo'])): ?>
          <img class="book-feature-cover"
               src="data:image/jpeg;base64,<?= base64_encode($feature['Photo']) ?>"
               alt="<?= htmlspecialchars($feature['TitreLivre']) ?>">
        <?php else: ?>
          <div class="book-feature-cover-placeholder">No cover</div>
        <?php endif; ?>

        <div class="book-feature-tag">
          <?= htmlspecialchars($feature['IntituleTheme']) ?>
        </div>

        <div class="book-feature-title">
          <?= htmlspecialchars($feature['TitreLivre']) ?>
        </div>

        <div class="book-feature-author">
          <?= htmlspecialchars($feature['NomAuteur']) ?>
        </div>

        <div class="book-feature-year">
          <?= htmlspecialchars($feature['AnneeEdition']) ?>
        </div>

        <a class="book-borrow-btn"
           href="livres/confirmBorrow.php?id=<?= $feature['NumLivre'] ?>">
          Borrow Book
        </a>

      </div>
      <?php endif; ?>

      <!-- SMALL BOOKS -->
      <?php foreach ($rest as $book): ?>
      <div class="book-cell">

        <?php if (!empty($book['Photo'])): ?>
          <img class="book-cell-cover"
               src="data:image/jpeg;base64,<?= base64_encode($book['Photo']) ?>"
               alt="<?= htmlspecialchars($book['TitreLivre']) ?>">
        <?php else: ?>
          <div class="book-cell-cover-placeholder"></div>
        <?php endif; ?>

        <div class="book-cell-body">

          <div class="book-cell-tag">
            <?= htmlspecialchars($book['IntituleTheme']) ?>
          </div>

          <div class="book-cell-title">
            <?= htmlspecialchars($book['TitreLivre']) ?>
          </div>

          <div class="book-cell-author">
            <?= htmlspecialchars($book['NomAuteur']) ?>
          </div>

          <a class="book-cell-btn"
             href="livres/confirmBorrow.php?id=<?= $book['NumLivre'] ?>">
            Borrow →
          </a>

        </div>

      </div>
      <?php endforeach; ?>

    </div>
  </div>

  <!-- HISTORY -->
  <div class="history-section">

    <div class="history-header">
      <p class="section-label">Borrow History</p>
      <a href="http://localhost/ALL_PROJECTS/Library/etudiant/livres/livre.php" class="new-borrow-btn">+ New Borrow</a>
    </div>

    <div class="history-list" id="historyList">

      <?php foreach ($history as $i => $row):

        $hidden = $i >= 3 ? 'hidden' : '';

        $map = [
          'approved' => ['Approved', 'status-approved'],
          'returned' => ['Returned', 'status-returned'],
          'pending'  => ['Pending',  'status-pending'],
          'rejected' => ['Rejected', 'status-refused'],
        ];

        $status = $map[$row['status']] ?? [ucfirst($row['status']), 'status-unknown'];
      ?>

      <div class="history-row <?= $hidden ?>">

        <?php if (!empty($row['Photo'])): ?>
          <img class="history-cover"
               src="data:image/jpeg;base64,<?= base64_encode($row['Photo']) ?>"
               alt="<?= htmlspecialchars($row['TitreLivre']) ?>">
        <?php else: ?>
          <div class="history-cover-placeholder"></div>
        <?php endif; ?>

        <div>
          <div class="history-title">
            <?= htmlspecialchars($row['TitreLivre']) ?>
          </div>

          <div class="history-dates">
            <span>
              Borrowed <strong><?= htmlspecialchars($row['DatePret']) ?></strong>
            </span>

            <span>
              Return <strong><?= htmlspecialchars($row['DateRetour'] ?? '—') ?></strong>
            </span>
          </div>
        </div>

        <span class="status-pill <?= $status[1] ?>">
          <?= $status[0] ?>
        </span>

      </div>

      <?php endforeach; ?>

    </div>

    <?php if (count($history) > 3): ?>
    <div class="show-more-wrap">
      <button class="show-more-btn" onclick="showMore()" id="showMoreBtn">
        Show more
      </button>
    </div>
    <?php endif; ?>

  </div>

</div>

<script>
function showMore() {
  const rows = document.querySelectorAll('#historyList .history-row.hidden');
  Array.from(rows).slice(0, 3).forEach(r => r.classList.remove('hidden'));

  if (document.querySelectorAll('#historyList .history-row.hidden').length === 0) {
    document.getElementById('showMoreBtn').style.display = 'none';
  }
}
</script>

</body>
</html>