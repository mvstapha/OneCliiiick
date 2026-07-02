<?php
require("adminAuth.php");
require("../config/db.php");

$type = $_GET["type"] ?? "theme";
$id   = $_GET["id"] ?? null;

$config = [
    "author" => ["table"=>"auteur","fields"=>["NomAuteur","AdresseAuteur"], "pk"=>"NumAuteur"],
    "editor" => ["table"=>"editeur","fields"=>["NomEditeur","AdresseEditeur"], "pk"=>"NumEditeur"],
    "theme"  => ["table"=>"theme","fields"=>["IntituleTheme"], "pk"=>"NumTheme"]
];

if (!isset($config[$type]) || !$id) exit;

$entity = $config[$type];

/* GET DATA */
$stmt = $cnx->prepare("SELECT * FROM {$entity['table']} WHERE {$entity['pk']} = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_NUM);

if (!$row) exit;

/* UPDATE */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $values = [];

    foreach ($entity["fields"] as $f) {
        $values[] = $_POST[$f] ?? '';
    }

    $set = implode(" = ?, ", $entity["fields"]) . " = ?";

    $values[] = $id;

    $stmt = $cnx->prepare("
        UPDATE {$entity['table']}
        SET $set
        WHERE {$entity['pk']} = ?
    ");

    $stmt->execute($values);

    header("Location: manage_entities.php?type=$type");
    exit;
}
?>

<link rel="stylesheet" href="../assets/css/adminStyle.css">

<?php require("sideBarAdmin.php") ?>

<div class="main">

  <div class="dashboard-header">
    <div class="welcome">
      <h1>Edit <?= ucfirst($type) ?></h1>
      <p>Update <?= $type ?> information</p>
    </div>
  </div>

  <div class="form-wrapper">

    <form method="POST" class="book-form">

      <?php foreach ($entity["fields"] as $i => $f): ?>

        <label><?= $f ?></label>
        <input 
            name="<?= $f ?>" 
            value="<?= htmlspecialchars($row[$i + 1]) ?>">

      <?php endforeach; ?>

      <button class="submit-btn">Update <?= ucfirst($type) ?></button>

    </form>

  </div>

</div>