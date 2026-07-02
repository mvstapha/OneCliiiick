<?php
require("../studentAuth.php");
require("../../config/db.php");

$studentId = $_SESSION["user"]["NumEtd"];
$success = null;

/* UPDATE PROFILE */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom     = $_POST["NomEtd"] ?? '';
    $prenom  = $_POST["PrenomEtd"] ?? '';
    $adresse = $_POST["AdresseEtd"] ?? '';
    $email   = $_POST["Email"] ?? '';

    /* GET CURRENT USER */
    $sql = "SELECT * FROM etudiant WHERE NumEtd = ?";
    $req = $cnx->prepare($sql);
    $req->execute([$studentId]);
    $currentUser = $req->fetch(PDO::FETCH_ASSOC);

    $photo = $currentUser["ProfilePhoto"];

    if (!empty($_FILES["ProfilePhoto"]["tmp_name"])) {
        $photo = file_get_contents($_FILES["ProfilePhoto"]["tmp_name"]);
    }

    /* PASSWORD MANAGEMENT */
    $old_password     = $_POST["old_password"] ?? '';
    $new_password     = $_POST["new_password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    $finalPassword = $currentUser["psswd"];

    if (
        !empty($old_password) ||
        !empty($new_password) ||
        !empty($confirm_password)
    ) {

        if ($old_password !== $currentUser["psswd"]) {

            $_SESSION["success"] = "Old password is incorrect";
            header("Location: myprofile.php");
            exit;

        } elseif ($new_password !== $confirm_password) {

            $_SESSION["success"] = "Passwords do not match";
            header("Location: myprofile.php");
            exit;

        } else {

            $finalPassword = $new_password;
        }
    }

    /* UPDATE DATABASE */
    $sql = "UPDATE etudiant
            SET NomEtd = ?,
                PrenomEtd = ?,
                AdresseEtd = ?,
                Email = ?,
                psswd = ?,
                ProfilePhoto = ?
            WHERE NumEtd = ?";

    $req = $cnx->prepare($sql);
    $req->execute([
        $nom,
        $prenom,
        $adresse,
        $email,
        $finalPassword,
        $photo,
        $studentId
    ]);

    $_SESSION["success"] = "Profile updated successfully";

    header("Location: myprofile.php");
    exit;
}

/* LOAD FRESH USER DATA */
$sql = "SELECT * FROM etudiant WHERE NumEtd = ?";
$req = $cnx->prepare($sql);
$req->execute([$studentId]);
$user = $req->fetch(PDO::FETCH_ASSOC);

/* SUCCESS MESSAGE */
$success = $_SESSION["success"] ?? null;
unset($_SESSION["success"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/etudiantStyle.css">

</head>

<body>

<?php require("../etudiantNav.php"); ?>

<div class="page">

<?php if($success): ?>
  <div class="success"><?= $success ?></div>
<?php endif; ?>

<div class="profile-wrap">

  <!-- LEFT CARD -->
  <div class="card leftcard" style="text-align:center;">
    <div class="firstpart">
    <?php if(!empty($user["ProfilePhoto"])): ?>
      <img class="avatar" src="data:image/jpeg;base64,<?= base64_encode($user["ProfilePhoto"]) ?>">
    <?php else: ?>
      <div class="avatar" style="display:flex;align-items:center;justify-content:center;background:#e8e4dc;">
        No Photo
      </div>
    <?php endif; ?>

    <div class="name"><?= htmlspecialchars($user["PrenomEtd"]." ".$user["NomEtd"]) ?></div>
    <div class="role">Student Account</div>
    </div>
    <div class="secondpart">
    <a class="deleteacc" href="http://localhost/ALL_PROJECTS/Library/etudiant/profile/deleteaccount.php">Delete My Account</a>
    </div>
</div>

  <!-- RIGHT FORM -->
  <div class="card">

    <form method="POST" enctype="multipart/form-data" class="form">

      <div class="form-group">
        <label>First Name</label>
        <input type="text" name="PrenomEtd" value="<?= htmlspecialchars($user["PrenomEtd"]) ?>">
      </div>

      <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="NomEtd" value="<?= htmlspecialchars($user["NomEtd"]) ?>">
      </div>

      <div class="form-group full">
        <label>Address</label>
        <input type="text" name="AdresseEtd" value="<?= htmlspecialchars($user["AdresseEtd"]) ?>">
      </div>

      <div class="form-group">
        <label>Username</label>
        <input disabled type="text" name="login" value="<?= htmlspecialchars($user["login"]) ?>">
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="Email" value="<?= htmlspecialchars($user["Email"]) ?>">
      </div>
      <div class="form-group full">
        <label>Profile Photo</label>
        <input type="file" name="ProfilePhoto">
      </div>

      <div class="form-group full">

  <button type="button" class="pwd-toggle" onclick="togglePwdBox()">
    Change Password
  </button>

  <div id="pwdBox" class="pwd-box" style="display:none; margin-top:12px;">

    <input type="password" name="old_password" placeholder="Old password">

    <input type="password" name="new_password" placeholder="New password">

    <input type="password" name="confirm_password" placeholder="Confirm new password">

  </div>
</div>

      

      <div class="form-group full">
        <button class="btn" type="submit">Save Changes</button>
      </div>

    </form>

  </div>

</div>

</div>

<script>
function togglePwdBox() {
  const box = document.getElementById("pwdBox");
  box.style.display = (box.style.display === "none") ? "block" : "none";
}
</script>
</body>
</html>