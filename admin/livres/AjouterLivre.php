<?php 
require("../adminAuth.php");
require("../../config/db.php");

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
$success = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = $_POST["title"] ?? '';
    $author = $_POST["author"] ?? '';
    $editor = $_POST["editor"] ?? '';
    $theme = $_POST["theme"] ?? '';
    $yearEdition = $_POST["edition"] ?? '';
    $description = $_POST["description"] ?? '';
    $cover = $_FILES["cover"] ?? null;

    if (
        empty($title) ||
        empty($author) ||
        empty($editor) ||
        empty($yearEdition) ||
        empty($cover["name"])
    ) {
        $error = "All fields must be filled in!";
    }else{
    if ($cover["size"] <= 5 * 1024 * 1024 && getimagesize($cover["tmp_name"]) !== false && $cover["type"] === "image/jpeg"){
    $photo = file_get_contents($cover["tmp_name"]);

    $request = $cnx->prepare("
    INSERT INTO livre
    (TitreLivre, NumAuteur, NumEditeur, NumTheme, AnneeEdition, Photo, description)
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $request->execute([$title, $author, $editor, $theme, $yearEdition, $photo, $description]);
    $success = "Book has been successfuly added";
    $_SESSION["successBookAdded"] = $success;
    header("location: AjouterLivre.php");
    exit;

    }else{
        $error = "Cover must be JPEG and less than 5MB";

    }
}
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Book</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/adminStyle.css">
</head>

<body>

<?php require("../sideBarAdmin.php"); ?>

<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">

    <div class="welcome">
      <h1>Add New Book</h1>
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
  <form class="book-form" method="POST" action="" enctype="multipart/form-data">
    

   <label for="title">Book Title</label>
    <input name="title" id="title" type="text" value="<?php echo (htmlspecialchars($_POST['title'] ?? '')) ?>" placeholder="Ex: Atomic Habits">
    
    <label for="author">Author</label>
    <select name="author" id="author">
        <option value="" selected disabled>Select an author</option>
        <?php 
        foreach($authors as $author){
            echo "<option value='{$author[0]}'>{$author[1]}</option>";
        }
        ?>
    </select>

    <label for="editor">Editor</label>
    <select name="editor" id="editor">
        <option value="" selected disabled>Select an editor</option>
        <?php 
        foreach($editors as $editor){
            echo "<option value='{$editor[0]}'>{$editor[1]}</option>";
        }
        ?>
    </select>

    </select>

    <label for="theme">Theme</label>
    <select name="theme" id="theme">
        <option value="" selected disabled>Select a theme</option>
        <?php 
        foreach($themes as $theme){
            echo "<option value='{$theme[0]}'>{$theme[1]}</option>";
        }
        ?>
    </select>


    <label for="edition">Year of Edition</label>
    <input name="edition" value="<?php echo ( htmlspecialchars($_POST['edition'] ?? '')) ?>" id="edition" type="number" placeholder="Ex: 2026">

    <label for="cover">Cover</label>
    <input name="cover" id="cover" class="full" type="file">

    <label for="description">Description (optional)</label>
    <textarea name="description" class="full" placeholder="Write up to 1,000 characters...">
        <?php echo (htmlspecialchars($_POST['description'] ?? '')) ?>
    </textarea>


    <button class="submit-btn">Create Book</button>


  </form>
</div>

</div>

<script src="../../assets/js/script.js"></script>
</body>
</html>