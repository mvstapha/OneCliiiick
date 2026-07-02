<?php
session_start();

define('BASE_URL', '/ALL_PROJECTS/Library/');
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: " . BASE_URL . "index.php");

    exit;
}
?>





