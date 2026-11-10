<?php
session_start();
include_once('config.php');

if (empty($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit();
}

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Kërkesë e pavlefshme (Gabim CSRF Token).");
}

if (isset($_POST['id']) && filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
    $id = (int)$_POST['id'];

    $sql = "UPDATE `bookings` SET `is_approved` = 0 WHERE id = :id";
    $prep = $conn->prepare($sql);
    $prep->bindParam(':id', $id, PDO::PARAM_INT);
    $prep->execute();
}

header("Location: bookings.php");
exit();
?>