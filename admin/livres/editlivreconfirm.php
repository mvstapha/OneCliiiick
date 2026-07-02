<?php 
require("../adminAuth.php");
require("../../config/db.php");

$bookId = $_GET["id"] ?? null;

if (!$bookId) {
    header("Location: livres.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = $_POST["title"] ?? '';
    $author = $_POST["author"] ?? '';
    $editor = $_POST["editor"] ?? '';
    $theme = $_POST["theme"] ?? '';
    $yearEdition = $_POST["edition"] ?? '';
    $description = $_POST["description"] ?? '';
    $cover = $_FILES["cover"] ?? null;

    if (
        empty($title) ||
        empty($author) ||
        empty($editor) ||
        empty($theme) ||
        empty($yearEdition)
    ) {
        $error = "All required fields must be filled!";
    } else {

        // CASE 1: new image uploaded
        if (!empty($cover["name"])) {

            if (
                $cover["size"] <= 5 * 1024 * 1024 &&
                getimagesize($cover["tmp_name"]) !== false
            ) {
                $photo = file_get_contents($cover["tmp_name"]);

                $request = $cnx->prepare("
                    UPDATE livre 
                    SET TitreLivre=?, NumAuteur=?, NumEditeur=?, NumTheme=?, AnneeEdition=?, description=?, Photo=?
                    WHERE NumLivre=?
                ");

                $request->execute([
                    $title,
                    $author,
                    $editor,
                    $theme,
                    $yearEdition,
                    $description,
                    $photo,
                    $bookId
                ]);

            } else {
                $error = "Cover must be JPEG and under 5MB";
            }

        } 
        // CASE 2: no new image → keep old image
        else {
            $request = $cnx->prepare("
                UPDATE livre 
                SET TitreLivre=?, NumAuteur=?, NumEditeur=?, NumTheme=?, AnneeEdition=?, description=?
                WHERE NumLivre=?
            ");

            $request->execute([
                $title,
                $author,
                $editor,
                $theme,
                $yearEdition,
                $description,
                $bookId
            ]);
        }

        if (!isset($error)) {
            $_SESSION["successBookAdded"] = "Book updated successfully";
            header("Location: livres.php");
            exit;
        }
    }
}
?>