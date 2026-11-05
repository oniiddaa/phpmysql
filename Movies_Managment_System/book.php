<?php
session_start();
include_once('config.php');

$user_id = $_SESSION['id'] ?? null;
$movie_id = $_SESSION['movie_id'] ?? null;

if (!$user_id || !$movie_id) {
    header("Location: home.php");
    exit;
}

$nr_tickets = $_POST['nr_tickets'];
$date = $_POST['date'];
$time = $_POST['time'];

$sql = "INSERT INTO bookings(user_id, movie_id, nr_tickets, date, time, is_approved)
        VALUES (:user_id, :movie_id, :nr_tickets, :date, :time, :is_approved)";

$insertBooking = $conn->prepare($sql);
$insertBooking->execute([
    ':user_id' => $user_id,
    ':movie_id' => $movie_id,
    ':nr_tickets' => $nr_tickets,
    ':date' => $date,
    ':time' => $time,
    ':is_approved' => 'false'
]);

header("Location: home.php");
exit;
?>