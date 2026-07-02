<?php 
require("../adminAuth.php");
require("../../config/db.php");

if (!isset($_GET["id"]) || empty($_GET["id"])){
    header("Location: livres.php");
}

function getBook(){
    global $cnx;

    $request = $cnx->prepare("
        SELECT 
            l.TitreLivre,
            a.NomAuteur,
            l.NumAuteur,
            e.NomEditeur,
            l.NumEditeur,
            t.IntituleTheme,
            l.NumTheme,
            l.AnneeEdition,
            l.description,
            l.Photo
        FROM livre l
        JOIN auteur a ON l.NumAuteur = a.NumAuteur
        JOIN editeur e ON l.NumEditeur = e.NumEditeur
        JOIN theme t ON l.NumTheme = t.NumTheme
        WHERE l.NumLivre = ?
    ");

    $request->execute([$_GET["id"]]);
    return $request->fetch(PDO::FETCH_NUM);
}
$book = getBook();

if (!$book) {
    header("Location: livres.php");
    exit;
}

$title = $book[0];

$authorId = $book[2];
$editorId = $book[4];
$themeId = $book[6];

$yearEdition = $book[7];
$description = $book[8];
$cover = $book[9];

function GetEditors(){
    global $cnx;
    $request = $cnx->prepare("SELECT * from editeur ORDER BY NomEditeur ASC;");
    $request->execute();
    return $request->fetchAll(PDO::FETCH_NUM);
}

function GetThemes(){
    global $cnx;
    $request = $cnx->prepare("SELECT * from theme ORDER BY IntituleTheme ASC;");
    $request->execute();
    return $request->fetchAll(PDO::FETCH_NUM);
}
function GetAuthor(){
    global $cnx;
    $request = $cnx->prepare("SELECT * from auteur ORDER BY NomAuteur ASC;");
    $request->execute();
    return $request->fetchAll(PDO::FETCH_NUM);
}
$themes = GetThemes();
$editors = GetEditors();
$authors = GetAuthor();

$error = null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Book</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/adminStyle.css">
</head>

<body>

<?php require("../sideBarAdmin.php"); ?>

<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">

    <div class="welcome">
      <h1>Edit Book</h1>
      <p>Create a new book entry in the library system.</p>
    </div>

  </div>
      <?php 
    if ($error != null){
    ?>
    <div class="alert">
          <?php echo $error; ?>
        </div>
    <?php
    }
    if (isset($_SESSION["successBookAdded"])){
    ?>
    <div class="success">
          <?php echo $_SESSION["successBookAdded"]; ?>
        </div>
    <?php
    unset($_SESSION["successBookAdded"]);
    }
    ?>
  <!-- FORM CARD -->
  <div class="form-wrapper">

  <form class="book-form edit-layout" action="editLivreconfirm.php?id=<?= $_GET['id'] ?>" method="POST" enctype="multipart/form-data">

    <!-- LEFT SIDE -->
    <div class="form-left">

      <label for="title">Book Title</label>
      <input name="title" id="title" type="text" value="<?= $title ?>">

      <label for="author">Author</label>
        <select name="author" id="author">
            <?php foreach($authors as $a){ ?>
                <option value="<?= $a[0] ?>" <?= $a[0] == $authorId ? 'selected' : '' ?>>
                    <?= $a[1] ?>
                </option>
            <?php } ?>
        </select>

      <label for="editor">Editor</label>
      <select name="editor" id="editor">
        <?php foreach($editors as $e){ ?>
            <option value="<?= $e[0] ?>" <?= $e[0] == $editorId ? 'selected' : '' ?>>
                <?= $e[1] ?>
            </option>
        <?php } ?>
    </select>

      <label for="theme">Theme</label>
        <select name="theme" id="theme">
            <?php foreach($themes as $t){ ?>
                <option value="<?= $t[0] ?>" <?= $t[0] == $themeId ? 'selected' : '' ?>>
                    <?= $t[1] ?>
                </option>
            <?php } ?>
        </select>

      <label for="edition">Year of Edition</label>
      <input name="edition" id="edition" type="number" value="<?= $yearEdition ?>">

      <label for="description">Description</label>
      <textarea name="description"><?= $description ?></textarea>

      <button class="submit-btn">Update Book</button>

    </div>

    <!-- RIGHT SIDE -->
    <div class="form-right">

      <label class="file-label">Change Cover</label>
      <input type="file" name="cover" class="file-input">
      <div class="cover-box">
        <img src="data:image/jpeg;base64,<?= base64_encode($cover) ?>" alt="Book Cover" class="CoverEdit">
      </div>

      

    </div>

  </form>

</div>

</div>

<script src="../../assets/js/script.js"></script>
</body>
</html>