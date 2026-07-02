<?php 
require("../adminAuth.php");
require("../../config/db.php");

if (!isset($_GET["id"])){
    header("Location: prets.php");
}
$success = null;
$id = $_GET["id"];
$request = $cnx->prepare("DELETE FROM pret WHERE id_pret = ?");
$request->execute([$id]);
header("Location: prets.php");
exit;

?>