<?php
require("adminAuth.php");
require("../config/db.php");

$type = $_GET["type"] ?? "theme";
$id   = $_GET["id"] ?? null;

$config = [
    "author" => ["table"=>"auteur", "pk"=>"NumAuteur"],
    "editor" => ["table"=>"editeur", "pk"=>"NumEditeur"],
    "theme"  => ["table"=>"theme", "pk"=>"NumTheme"]
];

if (!isset($config[$type]) || !$id) exit;

$entity = $config[$type];

$stmt = $cnx->prepare("
    DELETE FROM {$entity['table']}
    WHERE {$entity['pk']} = ?
");

$stmt->execute([$id]);

header("Location: manage_entities.php?type=$type");
exit;
?>