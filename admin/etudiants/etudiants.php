<?php 
require("../adminAuth.php");
require("../../config/db.php");
$search = $_GET["search"] ?? '';

function getEtudiants($search = null){
  global $cnx;

  $sql = "
    SELECT *
    FROM etudiant
  ";

  $params = [];

  if (!empty($search)) {
    $sql .= "
      WHERE NomEtd LIKE ?
      OR PrenomEtd LIKE ?
      OR Email LIKE ?
      OR login LIKE ? 
      OR AdresseEtd LIKE ? 
    ";

    $params = ["%$search%", "%$search%", "%$search%", "%$search%", "%$search%"];
  }

  $request = $cnx->prepare($sql);
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_NUM);
}

$TousEtudiants = getEtudiants($search);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students Management</title>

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
      <h1>Students Management</h1>
      <p>Manage, edit, and organize all students efficiently.</p>
    </div>

    
    <form method="GET" action="" class="search-row">
      <input type="text" name="search" placeholder="Search by name, address, email...">

      <button class="search-btn" type="submit">Search</button>

      <button class="add-btn"><a href="ajouteretudiant.php">+ Add Student</a></button>
    </form>

  </div>

  <!-- TABLE -->
  <div class="table-wrapper">
    <table class="books-table">
      
      <thead>
        <tr>
          <th>Profil</th>
          <th>First name</th>
          <th>Last name</th>
          <th>Address</th>
          <th>Login</th>
          <th>Email</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php        
        foreach ($TousEtudiants as $etudiant){

            $imgTag = '';

            if(!empty($etudiant[7])){
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->buffer($etudiant[7]);

                $imgTag = "<img class='profile-img' src='data:{$mime};base64," . base64_encode($etudiant[7]) . "' alt=''>";
            }
            else{
                $imgTag = "<img class='profile-img' src='../../assets/img/defaultAvatar.webp' alt=''>";
            }

            echo ("<tr>
              <td>{$imgTag}</td>
              <td>{$etudiant[2]}</td>
              <td>{$etudiant[1]}</td>
              <td>{$etudiant[3]}</td>
              <td>{$etudiant[4]}</td>
              <td>{$etudiant[6]}</td>
              <td>
                <button class='edit-btn'><a href='editetudiant.php?id={$etudiant[0]}' class='edit-btn'>Edit</a></button>
                <button class='delete-btn'><a href='deleteetudiant.php?id={$etudiant[0]}' class='delete-btn' onclick=\"return confirm('Are you sure to delete this book?')\">Delete</a></button>
              </td>
            </tr>" );
        } 
        ?>

      </tbody>

    </table>
  </div>

</div>

</body>
</html>