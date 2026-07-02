<?php 
require("../adminAuth.php");
require("../../config/db.php");

if (!isset($_GET["id"]) || empty($_GET["id"])){
    header("Location: etudiants.php");
    exit;
}

function getEtudiant(){
    global $cnx;

    $request = $cnx->prepare("
        SELECT *
        FROM etudiant e
        WHERE e.NumEtd = ?
    ");

    $request->execute([$_GET["id"]]);
    return $request->fetch(PDO::FETCH_NUM);
}

$etudiant = getEtudiant();

if (!$etudiant) {
    header("Location: etudiants.php");
    exit;
}

$firstname = $etudiant[2];
$lastname  = $etudiant[1];
$address   = $etudiant[3];
$login     = $etudiant[4];
$email     = $etudiant[6];
$profile   = $etudiant[7];

$error = null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/adminStyle.css">
</head>

<body>

<?php require("../sideBarAdmin.php"); ?>

<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">

    <div class="welcome">
      <h1>Edit Student</h1>
      <p>Edit student information in the library system.</p>
    </div>

  </div>

  <?php 
    if ($error != null){
  ?>
    <div class="alert">
      <?php echo $error; ?>
    </div>
  <?php } ?>

  <!-- FORM CARD -->
  <div class="form-wrapper">

  <form class="book-form edit-layout" action="editEtudiantconfirm.php?id=<?= $_GET['id'] ?>" method="POST" enctype="multipart/form-data">

    <!-- LEFT SIDE -->
    <div class="form-left">

      <label for="firstname">First Name</label>
      <input name="firstname" id="firstname" type="text" value="<?= $firstname ?>">

      <label for="lastname">Last Name</label>
      <input name="lastname" id="lastname" type="text" value="<?= $lastname ?>">

      <label for="address">Address</label>
      <input name="address" id="address" type="text" value="<?= $address ?>">

      <label for="login">Login</label>
      <input name="login" id="login" type="text" value="<?= $login ?>">

      <label for="email">Email</label>
      <input name="email" id="email" type="text" value="<?= $email ?>">

      <button class="submit-btn">Update Student</button>

    </div>

    <!-- RIGHT SIDE -->
    <div class="form-right">

      <label class="file-label">Change Profile Picture</label>
      <input type="file" name="profile" class="file-input">

      <div class="cover-box">
        <?php
            if (!empty($profile)) {
                echo '<img src="data:image/jpeg;base64,' . base64_encode($profile) . '" alt="Profile" class="CoverEdit">';
            } else {
                echo '<img src="../../assets/img/defaultAvatar.webp" alt="Profile" class="CoverEditPage">';
            }
        ?>
      </div>

    </div>

  </form>

</div>

</div>

<script src="../../assets/js/script.js"></script>
</body>
</html>