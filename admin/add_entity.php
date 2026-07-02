<?php
require("adminAuth.php");
require("../config/db.php");

$type = $_GET["type"] ?? "theme";

$config = [
    "author" => ["table"=>"auteur","fields"=>["NomAuteur","AdresseAuteur"]],
    "editor" => ["table"=>"editeur","fields"=>["NomEditeur","AdresseEditeur"]],
    "theme"  => ["table"=>"theme","fields"=>["IntituleTheme"]]
];

if (!isset($config[$type])) exit;

$entity = $config[$type];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $values = [];

    foreach ($entity["fields"] as $f) {
        $values[] = $_POST[$f] ?? '';
    }

    $placeholders = implode(",", array_fill(0, count($values), "?"));
    $fields = implode(",", $entity["fields"]);

    $stmt = $cnx->prepare("
        INSERT INTO {$entity['table']} ($fields)
        VALUES ($placeholders)
    ");

    $stmt->execute($values);

    header("Location: manage_entities.php?type=$type");
    exit;
}
?>
<head>
<link rel="stylesheet" href="../assets/css/adminStyle.css">

</head>

<?php require("sideBarAdmin.php") ?>

<div class="main">

  <div class="dashboard-header">
    <div class="welcome">
      <h1><?= ucfirst($type) ?> Management</h1>
      <p>Add new <?= $type ?> easily</p>
    </div>
  </div>

  <div class="form-wrapper">

    <form method="POST" class="book-form">

      <?php foreach ($entity["fields"] as $f): ?>
        
        <label><?= $f ?></label>
        <input name="<?= $f ?>" placeholder="Enter <?= $f ?>">

      <?php endforeach; ?>

      <button class="submit-btn">Add <?= ucfirst($type) ?></button>

    </form>

  </div>

</div>