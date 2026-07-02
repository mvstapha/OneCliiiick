<?php 
require("../adminAuth.php");
require("../../config/db.php");
$search = $_GET["search"] ?? '';
$status = $_POST["status"]?? '';
$removeFilter = $_POST["remove"] ?? '';

function getPrets($search = null){
    global $status;
  global $cnx;

  $sql = "
    select p.id_pret, l.Photo, l.TitreLivre, e.NomEtd, e.PrenomEtd, p.DatePret, p.DateRetour, p.status from pret p, livre l, etudiant e where p.NumEtd = e.NumEtd and p.NumLivre = l.NumLivre
  ";

  $params = [];

  if (!empty($search)) {
    $sql .= "
      and (l.TitreLivre LIKE ?
      OR e.PrenomEtd LIKE ?
      OR e.NomEtd LIKE ?)
    ";

    $params = ["%$search%", "%$search%", "%$search%"];
  }
  if (!empty($status)) {
    $sql .= "
      AND p.status LIKE ?
    ";

    $params = ["%$status%"];
  }
  if (!empty($removeFilter)){
    $sql = "select p.id_pret, l.Photo, l.TitreLivre, e.NomEtd, e.PrenomEtd, p.DatePret, p.DateRetour, p.status from pret p, livre l, etudiant e where p.NumEtd = e.NumEtd and p.NumLivre = l.NumLivre";
  }

  $request = $cnx->prepare($sql);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_NUM);
}

$TousPrets = getPrets($search);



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
      <h1>Borrows Management</h1>
      <p>Manage, edit, and organize all library borrow efficiently.</p>
    </div>

    
      <form method="GET" action="" class="search-row">
      <input type="text" name="search" placeholder="Search by title, author, editor...">

      <button class="search-btn" type="submit">Search</button>

      <button class="add-btn"><a href="AjouterPret.php">+ Add Borrow</a></button>
      </form>

      

  </div>

  <!-- TABLE -->
   <form class="filter-form" action="#" method="POST">
    <select name="status" id="">
        <option value="" disabled selected>Select a status</option>
        <option value="approved">Approved</option>
        <option value="pending">Pending</option>
        <option value="returned">Returned</option>
        <option value="rejected">Rejected</option>
    </select>
    <input type="submit" id="submitFilter" class="submitFilter" value="Filter">
    <input type="submit" name="remove" id="removeFilter" class="removeFilter" value="Remove Filter">
  </form>

  <div class="table-wrapper">

    <table class="books-table">
      

      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Student Name</th>
          <th>Borrow Date</th>
          <th>Return Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php        
            foreach ($TousPrets as $pret){
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($pret[1]); 
            $status = null;
            if ($pret[7] == "approved"){
                $status = "<td><p class = 'approved'>{$pret[7]}</p></td>";
            }elseif($pret[7] == "pending"){
                $status = "<td><p class = 'pending'>{$pret[7]}</p></td>";
            }elseif($pret[7] == "returned"){
                $status = "<td><p class = 'returned'>{$pret[7]}</p></td>";
            }else{
                $status = "<td><p class = 'rejected'>{$pret[7]}</p></td>";
            }
            echo ("<tr>
              <td><img class='book-img' src='data:{$mime};base64,".base64_encode($pret[1])."' alt=''></td>
              <td class='title'>{$pret[2]}</td>
              <td>{$pret[4]} {$pret[3]}</td>
              <td>{$pret[5]}</td>
              <td>{$pret[6]}</td>
              {$status}
              <td>
                <button class='edit-btn'><a href='editpret.php?id={$pret[0]}' class='edit-btn'>Edit</a></button>
                <button class='delete-btn'><a href='deletePrets.php?id={$pret[0]}' class='delete-btn' onclick=\"return confirm('Are you sure to delete this book?')\">Delete</a></button>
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

<script src="../../assets/js/script.js"></script>
</body>
</html>