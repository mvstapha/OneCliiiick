<?php 
require("../adminAuth.php");
require("../../config/db.php");

$etuiantId = $_GET["id"] ?? null;

if (!$etuiantId) {
    header("Location: etudiants.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstname = $_POST["firstname"] ?? '';
    $lastname = $_POST["lastname"] ?? '';
    $address = $_POST["address"] ?? '';
    $login = $_POST["login"] ?? '';
    $email = $_POST["email"] ?? '';
    $profile = $_FILES["profile"] ?? null;

    if (
        empty($firstname) ||
        empty($lastname) ||
        empty($address) ||
        empty($login) ||
        empty($email)
    ) {
        $error = "All required fields must be filled!";
    } else {

        // CASE 1: new image uploaded
        if (!empty($profile["name"])) {

            if (
                $profile["size"] <= 5 * 1024 * 1024 &&
                getimagesize($profile["tmp_name"]) !== false
            ) {
                $photo = file_get_contents($profile["tmp_name"]);

                $request = $cnx->prepare("
                    UPDATE etudiant 
                    SET NomEtd=?, PrenomEtd=?, AdresseEtd=?, login=?, Email=?, ProfilePhoto=?
                    WHERE NumEtd=?
                ");

                $request->execute([
                    $lastname,
                    $firstname,
                    $address,
                    $login,
                    $email,
                    $photo,
                    $etuiantId
                ]);

            } else {
                $error = "Cover must be JPEG and under 5MB";
            }

        } 
        // CASE 2: no new image → keep old image
        else {
            $request = $cnx->prepare("
                UPDATE etudiant 
                SET NomEtd=?, PrenomEtd=?, AdresseEtd=?, login=?, Email=?
                WHERE NumEtd=?
            ");

            $request->execute([
                    $lastname,
                    $firstname,
                    $address,
                    $login,
                    $email,
                    $etuiantId
            ]);
        }

        if (!isset($error)) {
            $_SESSION["successBookAdded"] = "Book updated successfully";
            header("Location: etudiants.php");
            exit;
        }
    }
}
?>