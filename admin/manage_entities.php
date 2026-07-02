<?php
require("adminAuth.php");
require("../config/db.php");

$type = $_GET["type"] ?? "theme";

/* =========================
   CONFIG
========================= */
$config = [
    "author" => [
        "table" => "auteur",
        "pk" => "NumAuteur",
        "fields" => ["NomAuteur", "AdresseAuteur"],
        "title" => "Authors Management"
    ],
    "editor" => [
        "table" => "editeur",
        "pk" => "NumEditeur",
        "fields" => ["NomEditeur", "AdresseEditeur"],
        "title" => "Editors Management"
    ],
    "theme" => [
        "table" => "theme",
        "pk" => "NumTheme",
        "fields" => ["IntituleTheme"],
        "title" => "Themes Management"
    ]
];

if (!isset($config[$type])) {
    header("Location: dashboard.php");
    exit;
}

$entity = $config[$type];

/* =========================
   FETCH ALL
========================= */
$stmt = $cnx->query("SELECT * FROM {$entity['table']}");
$data = $stmt->fetchAll(PDO::FETCH_NUM);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $entity["title"] ?></title>

<link rel="stylesheet" href="../assets/css/adminStyle.css">
</head>

<body>

<?php require("sideBarAdmin.php"); ?>

<div class="main">

<div class="dashboard-header">
  <h1><?= $entity["title"] ?></h1>
  <p>Manage all <?= $type ?> entries</p>

  <a href="add_entity.php?type=<?= $type ?>" class="add-btn">+ Add</a>
</div>

<div class="table-wrapper">

<table class="books-table">

<thead>
<tr>
<?php foreach ($entity["fields"] as $f): ?>
<th><?= $f ?></th>
<?php endforeach; ?>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($data as $row): ?>

<tr>

<?php for ($i = 1; $i <= count($entity["fields"]); $i++): ?>
<td><?= $row[$i] ?></td>
<?php endfor; ?>

<td>
<a class="edit-btn" href="edit_entity.php?type=<?= $type ?>&id=<?= $row[0] ?>">Edit</a>
<a class="delete-btn" href="delete_entity.php?type=<?= $type ?>&id=<?= $row[0] ?>"
onclick="return confirm('Delete this item?')">Delete</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>