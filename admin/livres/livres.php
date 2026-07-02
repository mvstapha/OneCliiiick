<?php 
require("../adminAuth.php");
require("../../config/db.php");
$search = $_GET["search"] ?? '';

function getLivres($search = null){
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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books Management</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/adminStyle.css">
</head>

<body>

<?php require("../sideBarAdmin.php"); ?>

<!-- MAIN CONTENT -->
<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">

    <div class="welcome">
      <h1>Books Management</h1>
      <p>Manage, edit, and organize all library books efficiently.</p>
    </div>

    
      <form method="GET" action="" class="search-row">
      <input type="text" name="search" placeholder="Search by title, author, editor...">

      <button class="search-btn" type="submit">Search</button>

      <button class="add-btn"><a href="AjouterLivre.php">+ Add Book</a></button>
      </form>

      

  </div>

  <!-- TABLE -->
  <div class="table-wrapper">
    <table class="books-table">
      

      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Author</th>
          <th>Editor</th>
          <th>Year</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php        
            foreach ($TousLivres as $livre){
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($livre[5]); 
            echo ("<tr>
              <td><img class='book-img' src='data:{$mime};base64,".base64_encode($livre[5])."' alt=''></td>
              <td class='title'>{$livre[1]}</td>
              <td>{$livre[2]}</td>
              <td>{$livre[3]}</td>
              <td>{$livre[4]}</td>
              <td>
                <button class='edit-btn'><a href='editLivre.php?id={$livre[0]}' class='edit-btn'>Edit</a></button>
                <button class='delete-btn'><a href='deleteLivre.php?id={$livre[0]}' class='delete-btn' onclick=\"return confirm('Are you sure to delete this book?')\">Delete</a></button>
              </td>
            </tr>" );
        } ?>

        <!-- <tr>
          <td><img src="../../assets/img/pragrmaticProgrammer.jpg" class="book-img"></td>
          <td class="title">Clean Code</td>
          <td>Robert C. Martin</td>
          <td>Prentice Hall</td>
          <td>2008</td>
          <td>
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr>

        <tr>
          <td><img src="../../assets/img/intoralgorithms.jpg" class="book-img"></td>
          <td class="title">Introduction to Algorithms</td>
          <td>Cormen</td>
          <td>MIT Press</td>
          <td>2022</td>
          <td>
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr>

        <tr>
          <td><img src="../../assets/img/js.png" class="book-img"></td>
          <td class="title">JavaScript Guide</td>
          <td>MDN</td>
          <td>Mozilla</td>
          <td>2023</td>
          <td>
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </td>
        </tr> -->

      </tbody>

    </table>
  </div>

</div>

</body>
</html>