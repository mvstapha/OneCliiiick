<?php
require("../studentAuth.php");
require("../../config/db.php");
$user = $_SESSION["user"];
$id = $user["NumEtd"];
$msg = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mdpss = $_POST["password"];
    $sure = $_POST["confirm_text"];
    $surecalc = isset($_POST["confirm_calc"]) ? (int)$_POST["confirm_calc"] : 0;
    if ($mdpss === $user["psswd"] and $sure === "IAMSURETODELETE" and $surecalc === 26){
        $request = $cnx->prepare("delete from etudiant where NumEtd = ?");
        $request->execute([$id]);
        session_destroy();
        header("location: ../dasboard.php");
        
    }else{
        $msg = "The password or confirmation is incorrect.";
    }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Figtree:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/etudiantStyle.css">
</head>

<body>

    <?php require("../etudiantNav.php"); ?>

    <div class="page">

        <div class="profile-wrap" style="grid-template-columns:1fr; max-width:700px; margin:80px auto;">

            <div class="card" style="border:2px solid #dc2626; box-shadow:0 15px 40px rgba(220,38,38,0.15);">

    <div class="page-label" style="color:#dc2626;">
        ⚠ EXTREME DANGER ZONE
    </div>

    <h1 class="page-h1" style="color:#0e0e0e;">
        This will <span style="color:#dc2626;">permanently destroy</span> your account
    </h1>

    <p class="hero-sub" style="margin-bottom:25px;">
        You are about to delete everything:
        <strong>profile, history, borrow records, preferences</strong>.
        There is no recovery. Not even by admin.
    </p>

    <div style="
        padding:12px 14px;
        border:1px solid #dc2626;
        background:#fee2e2;
        color:#991b1b;
        border-radius:6px;
        font-size:13px;
        margin-bottom:20px;
        font-weight:600;
    ">
        ☠ Once deleted, your data is gone forever.
    </div>

    <form action="#" method="post">

        <div class="form-group full">
            <label style="color:#dc2626;">
                ENTER YOUR PASSWORD TO CONTINUE
            </label>
            <input type="password" name="password" placeholder="Password required for deletion">
        </div>

        <div class="form-group full">
            <label style="color:#dc2626;">
                TYPE <strong class="typedelete">IAMSURETODELETE</strong> TO CONFIRM
            </label>
            <input type="text" name="confirm_text" placeholder="Type IAMSURETODELETE">
        </div>

        <div class="form-group full">
            <label style="color:#dc2626;">
                ANSWER <strong class="typedelete">123-97</strong> TO CONFIRM
            </label>
            <input type="number" name="confirm_calc" placeholder="123-97 = ...">
        </div>

        <div class="form-group full" style="display:flex; gap:12px; margin-top:10px;">

            <button type="submit" class="btn" style="
                background:#dc2626;
                animation:pulse 1.5s infinite;
                width:100%;
            " onclick="return confirm('Are you usre?')">
                DELETE MY ACCOUNT PERMANENTLY
            </button>

            <?php if(isset($msg)){ ?>
            <p class="errormsg"> <?php echo($msg) ?> </p>
            <?php
            } ?>

            <a href="myprofile.php" class="btn" style="
                background:#fff;
                color:#000;
                width:100%;
                text-align: center;
            ">
                Cancel
            </a>

        </div>

    </form>

</div>

        </div>

    </div>

</body>

</html>