<?php
require("../studentAuth.php");
require("../../config/db.php");

$studentId = $_SESSION["user"]["NumEtd"];
$bookId = $_GET["id"] ?? null;

if (!$bookId) {
    header("location: http://localhost/ALL_PROJECTS/Library");
}

/* ── HANDLE FORM SUBMIT ── */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $dateRetour = $_POST["DateRetour"] ?? null;
    $datePret = $_POST["DatePret"] ?? null;

    $sql = "INSERT INTO pret (NumEtd, NumLivre, DatePret, DateRetour, status)
            VALUES (?, ?, NOW(), ?, 'pending')";

    $req = $cnx->prepare($sql);
    $req->execute([$studentId, $bookId, $dateRetour]);

    header("Location: http://localhost/ALL_PROJECTS/Library/etudiant/dashboard.php");
    exit();
}

/* ── GET BOOK INFO ── */
$sql = "SELECT * FROM livre, auteur WHERE livre.NumAuteur = auteur.numAuteur and NumLivre = ?";
$req = $cnx->prepare($sql);
$req->execute([$bookId]);
$book = $req->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Borrow Book</title>

  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/etudiantStyle.css">

</head>

<body>

<?php require("../etudiantNav.php"); ?>

<div class="page">

  <div class="hero-strip">
    <div>
      <p class="hero-label">Borrow Book</p>
      <h1 class="hero-h1">Confirm your borrow</h1>
    </div>
  </div>

  <div class="borrow-container">

    <!-- BOOK PREVIEW -->
    <div>
      <?php if(!empty($book['Photo'])): ?>
        <img class="book-preview"
             src="data:image/jpeg;base64,<?= base64_encode($book['Photo']) ?>">
      <?php endif; ?>

      <div class="book-info">
        <h2><?= htmlspecialchars($book['TitreLivre']) ?></h2>
        <p class="authorName">Author: <?= htmlspecialchars($book['NomAuteur'] ?? '') ?></p>
        <p class="authorYear">Published in: <?= htmlspecialchars($book['AnneeEdition'] ?? '') ?></p>
      </div>
    </div>

    <!-- FORM -->
    <div class="borrow-card">

      <form method="POST">

        <div class="form-group">
          <label>Borrow Date</label>
          <input type="date" name="DatePret" class="form-input" required>
        </div>

        <div class="form-group">
          <label>Return Date</label>
          <input type="date" name="DateRetour" class="form-input">
        </div>

        <button type="submit" class="submit-btn">
          Confirm Borrow
        </button>

      </form>

    </div>

  </div>

</div>

</body>
</html>