<?php 
require("../adminAuth.php");
require("../../config/db.php");

if (!isset($_GET["id"])){
    header("Location: livres.php");
}
$success = null;
$id = $_GET["id"];
$request = $cnx->prepare("DELETE FROM livre WHERE NumLivre = ?");
$request->execute([$id]);
header("Location: livres.php");
exit;

?>