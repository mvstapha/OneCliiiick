<?php
    require("config/db.php");

    $error = null; 
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $lastName = $_POST["lastname"];
        $firstName = $_POST["firstname"];
        $Address = $_POST["address"];
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        if (empty($lastName) or empty($firstName) or empty($Address) or empty($username) or empty($email) or empty($password)){
          $error = "All fields must be filled in!";

        }
        else{

            $request = $cnx->prepare("SELECT * FROM etudiant where login = ?");
            $result = $request->execute([$username]);
            $row = $request->fetch(PDO::FETCH_NUM);
            if($row){
              $error = "Username already exist!";
            }
            else{

                $request = $cnx->prepare("INSERT INTO `etudiant`(`NomEtd`, `PrenomEtd`, `AdresseEtd`, `login`, `psswd`, `Email`) VALUES (?, ?, ?, ?, ?, ?)");
                $result = $request->execute([$lastName,$firstName,$Address,$username,$password,$email]);
                if($result){
                  header("Location: index.php");
                  exit;
                }else{
                  $error = "An error occured";
                }

            }
    }
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/register.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  
</head>

<body>

  <div class="login-card">
    <div class="title">Create Account</div>
    <div class="subtitle">Join us</div>

      <form method="POST" onsubmit="return ValidatePassword()">

  <!-- Last Name + First Name -->
  <div class="row g-2 mb-3">
    <div class="col-6">
      <input type="text" name="lastname" class="form-control" placeholder="Last Name" value="<?= $_POST['lastname'] ?? '' ?>" >
    </div>
    <div class="col-6">
      <input type="text" name="firstname" class="form-control" placeholder="First Name" value="<?= $_POST['firstname'] ?? '' ?>">
    </div>
  </div>

  <!-- Address -->
  <div class="mb-3">
    <input type="text" class="form-control" name="address" placeholder="Address" value="<?= $_POST['address'] ?? '' ?>" >
  </div>

  <!-- Username -->
  <div class="mb-3">
    <input type="text" class="form-control" name="username" placeholder="Username" value="<?= $_POST['username'] ?? '' ?>">
  </div>

  <!-- Email -->
  <div class="mb-3">
    <input type="email" class="form-control" name="email" placeholder="Email address3" value="<?= $_POST['email'] ?? '' ?>" >
  </div>

  <!-- Password + Confirm Password -->
  <div class="row g-2 mb-3">
    <div class="col-6">
      <div class="position-relative">
        <input type="password" class="form-control" onpaste="return false" oninput="liveCheckMatch(); checkStrength()" id="Pass1" name="password" placeholder="Password" >
        <button type="button" onclick="togglePassword('Pass1', this)" class="toggle-btn">
          <i class="fas fa-eye" id="EyeIcon"></i>
        </button>
      </div>
    </div>
    <div class="col-6">
      <input type="password" class="form-control" onpaste="return false" oninput="liveCheckMatch()" id="Pass2"  placeholder="Confirm" >
    </div>
    <div id="strengthText"></div>
    <p class="passwordRules">Use 8+ characters with uppercase, lowercase, number, and symbol.</p>
  </div>


  <button type="submit" class="btn btn-primary w-100">Create account</button>


  <div id="psswdNotMatch" class=""></div>

  <?php if (isset($error)) { ?>
        <div class="alertMsg">
          <?php echo $error; ?>
        </div>
      <?php } ?>
  <div class="divider"></div>

  <p class="text-center mt-3" style="color:#cbd5e1; font-size:0.85rem;">
    Already have an account?
    <a href="index.php" class="small-link">Login</a>
  </p>

</form>
  </div>

  <script src="assets/js/script.js"></script>
</body>
</html>