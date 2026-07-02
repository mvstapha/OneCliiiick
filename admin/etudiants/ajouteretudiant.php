<?php 
require("../adminAuth.php");
require("../../config/db.php");

$error = null;
$success = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = $_POST["nom"] ?? '';
    $prenom = $_POST["prenom"] ?? '';
    $adresse = $_POST["adresse"] ?? '';
    $login = $_POST["login"] ?? '';
    $password = $_POST["password"] ?? '';
    $email = $_POST["email"] ?? '';
    $photo = $_FILES["photo"] ?? null;

    if (
        empty($nom) ||
        empty($prenom) ||
        empty($adresse) ||
        empty($login) ||
        empty($password) ||
        empty($email)
    ) {
        $error = "All fields must be filled in!";
    }
    else {

        // PROFILE PHOTO (optional but recommended)
        $photoData = null;

        if (!empty($photo["name"])) {

            if (
                $photo["size"] <= 5 * 1024 * 1024 &&
                getimagesize($photo["tmp_name"]) !== false &&
                in_array($photo["type"], ["image/jpeg", "image/png"])
            ) {
                $photoData = file_get_contents($photo["tmp_name"]);
            } else {
                $error = "Profile photo must be JPG or PNG and less than 5MB";
            }
        }

        if ($error === null) {

            $request = $cnx->prepare("
                INSERT INTO etudiant
                (NomEtd, PrenomEtd, AdresseEtd, login, psswd, Email, ProfilePhoto)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $request->execute([
                $nom,
                $prenom,
                $adresse,
                $login,
                $password,   // ⚠️ plain password (as you requested)
                $email,
                $photoData
            ]);

            $_SESSION["successStudentAdded"] = "Student added successfully";
            header("location: AjouterEtudiant.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/adminStyle.css">

  <style>
    .photo-preview{
      width:90px;
      height:90px;
      border-radius:50%;
      object-fit:cover;
      margin-top:8px;
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
  </style>
</head>

<body>

<?php require("../sideBarAdmin.php"); ?>

<div class="main">

  <!-- HEADER -->
  <div class="dashboard-header">
    <div class="welcome">
      <h1>Add New Student</h1>
      <p>Create a student account with profile photo.</p>
    </div>
  </div>

  <!-- ERROR -->
  <?php if ($error): ?>
    <div class="alert"><?= $error ?></div>
  <?php endif; ?>

  <!-- SUCCESS -->
  <?php if (isset($_SESSION["successStudentAdded"])): ?>
    <div class="success">
      <?= $_SESSION["successStudentAdded"] ?>
    </div>
    <?php unset($_SESSION["successStudentAdded"]); ?>
  <?php endif; ?>

  <!-- FORM -->
  <div class="form-wrapper">

    <form class="book-form" method="POST" enctype="multipart/form-data">

      <label>First Name</label>
      <input type="text" name="prenom" placeholder="Ex: John"
        value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">

      <label>Last Name</label>
      <input type="text" name="nom" placeholder="Ex: Doe"
        value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">

      <label>Address</label>
      <input type="text" name="adresse" placeholder="Ex: Agadir"
        value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">

      <label>Login</label>
      <input type="text" name="login" placeholder="Ex: johndoe"
        value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">

      <label>Password</label>
      <input type="text" name="password" placeholder="Enter password"
        value="<?= htmlspecialchars($_POST['password'] ?? '') ?>">

      <label>Email</label>
      <input type="email" name="email" placeholder="Ex: john@gmail.com"
        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

      <label>Profile Photo</label>
      <input type="file" name="photo" accept="image/*">

      <button type="submit" class="submit-btn">Create Student</button>

    </form>

  </div>

</div>

<script src="../../assets/js/script.js"></script>
</body>
</html>