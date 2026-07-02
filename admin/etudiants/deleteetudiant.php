<?php 
require("../adminAuth.php");
require("../../config/db.php");

if (!isset($_GET["id"])){
    header("Location: etudiants.php");
}
$success = null;
$id = $_GET["id"];
$request = $cnx->prepare("DELETE FROM etudiant WHERE NumEtd = ?");
$request->execute([$id]);
header("Location: etudiants.php");
exit;

?>