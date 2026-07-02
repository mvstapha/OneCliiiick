<?php
require("../studentAuth.php");
require("../../config/db.php");

$studentId = $_SESSION["user"]["NumEtd"];


/*HISTORY */
$sql = "SELECT p.*, l.TitreLivre, l.Photo
        FROM pret p
        JOIN livre l ON p.NumLivre = l.NumLivre
        WHERE p.NumEtd = ?
        ORDER BY p.DatePret DESC";

$req = $cnx->prepare($sql);
$req->execute([$studentId]);
$history = $req->fetchAll(PDO::FETCH_ASSOC);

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
  <link rel="stylesheet" href="../../assets/css/etudiantStyle.css">
</head>

<body>

<?php require("../etudiantNav.php"); ?>
<div class="page">

  <!-- HISTORY -->
  <div class="history-section">

    <div class="history-header">
        <h1 class="hero-h1">
        Manage Your <br>
        <span class="accent-word">Borrows</span>
      </h1>
    </div>

    <div class="history-header">

  <div>
    <p class="section-label">Borrow History</p>

    <div class="filter-row">
      <button class="filter-btn active" onclick="filterStatus('all')">All</button>
      <button class="filter-btn" onclick="filterStatus('approved')">Approved</button>
      <button class="filter-btn" onclick="filterStatus('pending')">Pending</button>
      <button class="filter-btn" onclick="filterStatus('returned')">Returned</button>
      <button class="filter-btn" onclick="filterStatus('rejected')">Rejected</button>
    </div>
  </div>

  <a href="http://localhost/ALL_PROJECTS/Library/etudiant/livres/livre.php"
     class="new-borrow-btn">
    + New Borrow
  </a>

</div>

    <div class="borrow-grid" id="historyList">

      <?php foreach ($history as $i => $row):

        $hidden = $i >= 6 ? 'hidden' : '';

        $map = [
          'approved' => ['Approved', 'status-approved'],
          'returned' => ['Returned', 'status-returned'],
          'pending'  => ['Pending',  'status-pending'],
          'rejected' => ['Rejected', 'status-refused'],
        ];

        $status = $map[$row['status']] ?? [ucfirst($row['status']), 'status-unknown'];
      ?>

      <div class="history-row <?= $hidden ?>" data-status="<?= $row['status'] ?>">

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

    <?php if (count($history) > 6): ?>
    <div class="show-more-wrap">
      <button class="show-more-btn" onclick="showMore()" id="showMoreBtn">
        Show more
      </button>
    </div>
    <?php endif; ?>

  </div>

</div>

<script>
function filterStatus(status) {

  const cards = document.querySelectorAll('.history-row');
  const buttons = document.querySelectorAll('.filter-btn');

  buttons.forEach(btn => btn.classList.remove('active'));

  event.target.classList.add('active');

  cards.forEach(card => {

    const cardStatus = card.getAttribute('data-status');

    if (status === 'all' || cardStatus === status) {
      card.style.display = 'grid';
    } else {
      card.style.display = 'none';
    }

  });

  // hide show more when filtering
  const btn = document.getElementById('showMoreBtn');
  if (btn) btn.style.display = 'none';
}
function filterStatus(status, event) {

  const cards = document.querySelectorAll('.history-row');
  const buttons = document.querySelectorAll('.filter-btn');

  buttons.forEach(btn => btn.classList.remove('active'));

  if (event) {
    event.target.classList.add('active');
  }

  cards.forEach(card => {

    const cardStatus = card.getAttribute('data-status');

    if (status === 'all' || cardStatus === status) {
      card.style.display = 'grid';
    } else {
      card.style.display = 'none';
    }

  });

  // hide show more when filtering
  const btn = document.getElementById('showMoreBtn');
  if (btn) btn.style.display = 'none';
}


function showMore() {
  const rows = document.querySelectorAll('#historyList .history-row.hidden');

  Array.from(rows)
    .slice(0, 3)
    .forEach(r => r.classList.remove('hidden'));

  if (document.querySelectorAll('#historyList .history-row.hidden').length === 0) {
    document.getElementById('showMoreBtn').style.display = 'none';
  }
}
</script>

</body>
</html>