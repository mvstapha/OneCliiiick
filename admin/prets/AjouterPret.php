<?php
require("../adminAuth.php");
require("../../config/db.php");

$error = null;

/* Get books and students */
$livres = $cnx->query("SELECT NumLivre, TitreLivre FROM livre")
    ->fetchAll(PDO::FETCH_ASSOC);

$etudiants = $cnx->query("
SELECT NumEtd, NomEtd, PrenomEtd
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
        INSERT INTO pret
        (NumLivre,NumEtd,DatePret,DateRetour,status)
        VALUES(?,?,?,?,?)
        ");

        $request->execute([
            $NumLivre,
            $NumEtd,
            $DatePret,
            $DateRetour,
            $status
        ]);

        $_SESSION["successPretAdded"] = "Borrow added successfully";

        header("location:AjouterPret.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Borrow</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/adminStyle.css">

</head>

<body>

    <?php require("../sideBarAdmin.php"); ?>

    <div class="main">

        <div class="dashboard-header">

            <div class="welcome">
                <h1>Add New Borrow</h1>

                <p>Create a new borrow request.</p>

            </div>

        </div>


        <!-- ERROR -->
        <?php if ($error): ?>

            <div class="alert">
                <?= $error ?>
            </div>

        <?php endif; ?>


        <!-- SUCCESS -->
        <?php if (isset($_SESSION["successPretAdded"])): ?>

            <div class="success">

                <?= $_SESSION["successPretAdded"] ?>

            </div>

            <?php unset($_SESSION["successPretAdded"]); ?>

        <?php endif; ?>



        <div class="form-wrapper">

            <form class="book-form" method="POST">


                <label>Book</label>

                <select name="livre">

                    <option value="" disabled selected>
                        Select Book
                    </option>

                    <?php foreach ($livres as $livre): ?>

                        <option value="<?= $livre["NumLivre"] ?>">

                            <?= htmlspecialchars($livre["TitreLivre"]) ?>

                        </option>

                    <?php endforeach; ?>

                </select>



                <label>Student</label>

                <select name="etudiant">

                    <option value="" disabled selected>
                        Select Student
                    </option>

                    <?php foreach ($etudiants as $etudiant): ?>

                        <option value="<?= $etudiant["NumEtd"] ?>">

                            <?= htmlspecialchars(
                                $etudiant["PrenomEtd"] .
                                " " .
                                $etudiant["NomEtd"]
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>



                <label>Borrow Date</label>

                <input type="date" name="datePret" value="<?= htmlspecialchars($_POST["datePret"] ?? '') ?>">



                <label>Return Date</label>

                <input type="date" name="dateRetour" value="<?= htmlspecialchars($_POST["dateRetour"] ?? '') ?>">



                <label>Status</label>

                <select name="status">

                    <option value="" disabled selected>
                        Select status
                    </option>

                    <option value="approved">
                        Approved
                    </option>

                    <option value="pending">
                        Pending
                    </option>

                    <option value="returned">
                        Returned
                    </option>

                    <option value="rejected">
                        Rejected
                    </option>

                </select>


                <button type="submit" class="submit-btn">

                    Create Borrow

                </button>

            </form>

        </div>

    </div>

    <script src="../../assets/js/script.js"></script>

</body>

</html>