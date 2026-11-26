<?php
include_once("config.php");

$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

if ($id > 0) {
    $sql = "DELETE FROM pastas WHERE id = :id";
    $deletePasta = $conn->prepare($sql);
    $deletePasta->bindParam(':id', $id, PDO::PARAM_INT);
    $deletePasta->execute();
}

header('Location: manage.php');
exit;