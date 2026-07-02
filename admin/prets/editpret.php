<?php
require("../adminAuth.php");
require("../../config/db.php");

$error = null;

$id = $_GET["id"] ?? null;

if (!$id) {
    header("location: prets.php");
    exit;
}

/* Current borrow */
$request = $cnx->prepare("
SELECT *
FROM pret
WHERE id_pret = ?
");

$request->execute([$id]);

$pret = $request->fetch(PDO::FETCH_ASSOC);

if (!$pret) {
    header("location: prets.php");
    exit;
}


/* Books */
$livres = $cnx->query("
SELECT NumLivre,TitreLivre
FROM livre
")->fetchAll(PDO::FETCH_ASSOC);


/* Students */
$etudiants = $cnx->query("
SELECT NumEtd,NomEtd,PrenomEtd
FROM etudiant
")->fetchAll(PDO::FETCH_ASSOC);



if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $NumLivre = $_POST["livre"] ?? '';
    $NumEtd = $_POST["etudiant"] ?? '';
    $DatePret = $_POST["datePret"] ?? '';
    $DateRetour = $_POST["dateRetour"] ?? '';
    $status = $_POST["status"] ?? '';

    if (
        empty($NumLivre) ||
        empty($NumEtd) ||
        empty($DatePret) ||
        empty($DateRetour) ||
        empty($status)
    ) {

        $error = "All fields must be filled in!";

    } else {

        $request = $cnx->prepare("
        UPDATE pret
        SET
        NumLivre=?,
        NumEtd=?,
        DatePret=?,
        DateRetour=?,
        status=?
        WHERE id_pret=?
        ");

        $request->execute([

            $NumLivre,
            $NumEtd,
            $DatePret,
            $DateRetour,
            $status,
            $id

        ]);

        $_SESSION["successPretUpdated"] =
            "Borrow updated successfully";

        header("location: prets.php");

        exit;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Edit Borrow</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/adminStyle.css">

</head>

<body>

    <?php require("../sideBarAdmin.php"); ?>

    <div class="main">

        <div class="dashboard-header">

            <div class="welcome">

                <h1>Edit Borrow</h1>

                <p>Update borrow information.</p>

            </div>

        </div>


        <?php if ($error): ?>

            <div class="alert">

                <?= $error ?>

            </div>

        <?php endif; ?>


        <?php if (isset($_SESSION["successPretUpdated"])): ?>

            <div class="success">

                <?= $_SESSION["successPretUpdated"] ?>

            </div>

            <?php unset($_SESSION["successPretUpdated"]); ?>

        <?php endif; ?>


        <div class="form-wrapper">

            <form method="POST" class="book-form">


                <label>Book</label>

                <select name="livre">

                    <?php foreach ($livres as $livre): ?>

                        <option value="<?= $livre["NumLivre"] ?>" <?= ($livre["NumLivre"] == $pret["NumLivre"])
                              ? "selected" : "" ?>>

                            <?= htmlspecialchars($livre["TitreLivre"]) ?>

                        </option>

                    <?php endforeach; ?>

                </select>



                <label>Student</label>

                <select name="etudiant">

                    <?php foreach ($etudiants as $etudiant): ?>

                        <option value="<?= $etudiant["NumEtd"] ?>" <?= ($etudiant["NumEtd"] == $pret["NumEtd"])
                              ? "selected" : "" ?>>

                            <?= htmlspecialchars(
                                $etudiant["PrenomEtd"] .
                                " " .
                                $etudiant["NomEtd"]
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>



                <label>Borrow Date</label>

                <input type="date" name="datePret" value="<?= $pret["DatePret"] ?>">



                <label>Return Date</label>

                <input type="date" name="dateRetour" value="<?= $pret["DateRetour"] ?>">



                <label>Status</label>

                <select name="status">

                    <option value="approved" <?= $pret["status"] == "approved" ? "selected" : "" ?>>
                        Approved
                    </option>

                    <option value="pending" <?= $pret["status"] == "pending" ? "selected" : "" ?>>
                        Pending
                    </option>

                    <option value="returned" <?= $pret["status"] == "returned" ? "selected" : "" ?>>
                        Returned
                    </option>

                    <option value="rejected" <?= $pret["status"] == "rejected" ? "selected" : "" ?>>
                        Rejected
                    </option>

                </select>



                <button type="submit" class="submit-btn">

                    Update Borrow

                </button>

            </form>

        </div>

    </div>

    <script src="../../assets/js/script.js"></script>

</body>

</html>