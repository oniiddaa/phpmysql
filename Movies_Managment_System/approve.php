<?php
include_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list_movies.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "UPDATE bookings SET is_approved = 'true' WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: list_movies.php");
exit;
?>
 


