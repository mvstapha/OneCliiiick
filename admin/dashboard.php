<?php
require("adminAuth.php");
require("../config/db.php");
function getNom(){
  global $cnx;
  $request = $cnx->prepare("SELECT nom FROM `admin` WHERE id_admin = ?");
  $request->execute([$_SESSION["user"]["id_admin"]]);
  return $request->fetchColumn();
}
function NombrePret(){
  global $cnx;
  $request = $cnx->prepare("SELECT COUNT(*) FROM pret");
  $request->execute(); //referes to the symbols ? , each one fills in a placeholder
  return $request->fetchColumn();

}

function NombreLivre(){
  global $cnx;
  $request = $cnx->prepare("SELECT COUNT(*) FROM livre");
  $request->execute(); //referes to the symbols ? , each one fills in a placeholder
  return $request->fetchColumn();

}

function NombreEtudiants(){
  global $cnx;
  $request = $cnx->prepare("SELECT COUNT(*) FROM etudiant");
  $request->execute(); //referes to the symbols ? , each one fills in a placeholder
  return $request->fetchColumn();

}

$search = $_GET["q"] ?? '';

function getLivres($search = null){
  global $cnx;

  $sql = "
    SELECT 
      l.TitreLivre,
      a.NomAuteur,
      t.IntituleTheme,
      l.AnneeEdition,
      l.Photo
    FROM livre l
    JOIN auteur a ON l.NumAuteur = a.NumAuteur
    JOIN theme t ON l.NumTheme = t.NumTheme
  ";

  $params = [];

  if (!empty($search)) {
    $sql .= "
      WHERE l.TitreLivre LIKE ?
      OR a.NomAuteur LIKE ?
      OR t.IntituleTheme LIKE ?
    ";

    $params = ["%$search%", "%$search%", "%$search%"];
  }

  $request = $cnx->prepare($sql);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_NUM);
}

$TousLivres = getLivres($search);


?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/adminStyle.css">
</head>

<body>

<?php include("sideBarAdmin.php"); ?>

<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">

    <!-- WELCOME -->
    <div class="welcome">
      <h1>Hello <span class="highlight-name"><?php echo getNom() ?></span></h1>
      <p>Welcome back, here’s what’s happening in your library today.</p>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="search-row">
      <input type="text" name="q" placeholder="Search books by title, author, category...">
      <button type="submit" class="search-btn">Search</button>
    </form>

  </div>

  <!-- KPI CARDS -->
  <div class="cards">

    <div class="card">
      <h3>Nombre de prêts</h3>
      <p><?php echo NombrePret() ?></p> 
      
    </div>

    <div class="card">
      <h3>Nombre de livres</h3>
      <p><?php echo NombreLivre() ?></p> 
    </div>

    <div class="card">
      <h3>Nombre d'étudiants</h3>
      <p><?php echo NombreEtudiants() ?></p>
    </div>

  </div>

  <!-- BOOKS -->
  <h2 class="section-title">Livres</h2>
  
  <div class="book-grid">
    <?php        
      foreach ($TousLivres as $livre){
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->buffer($livre[4]); 
      echo ("<div class='book-card'>
        <img class='BookCoverDahboard' src='data:{$mime};base64,".base64_encode($livre[4])."' alt=''>
        <hr>
        <h4>{$livre[0]}</h4>
        <p>By {$livre[1]}</p>
        <p>Category: {$livre[2]}</p>
        <p>Pubilshed in {$livre[3]}</p>
      </div>" );
    } ?>


  </div>

</div>

</body>
</html>