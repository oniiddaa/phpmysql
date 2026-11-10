<?php
session_start();
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: home.php');
    exit;
}
$user_id = filter_var($_SESSION['id'] ?? null, FILTER_VALIDATE_INT);
$movie_id = filter_var($_SESSION['movie_id'] ?? null, FILTER_VALIDATE_INT);
$nr_tickets = filter_input(
    INPUT_POST,
    'nr_tickets',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 20]]
);
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$dateObject = DateTime::createFromFormat('Y-m-d', $date);
$timeObject = DateTime::createFromFormat('H:i', $time);
if (
    !$user_id ||
    !$movie_id ||
    !$nr_tickets ||
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $date ||
    !$timeObject ||
    $timeObject->format('H:i') !== $time
) {
    header('Location: booking.php?error=invalid_input');
    exit;
}
try {
    $sql = '
        INSERT INTO bookings
            (user_id, movie_id, nr_tickets, date, time, is_approved)
        VALUES
            (:user_id, :movie_id, :nr_tickets, :booking_date, :booking_time, :is_approved)
    ';
    $statement = $conn->prepare($sql);
    $statement->execute([
        ':user_id' => $user_id,
        ':movie_id' => $movie_id,
        ':nr_tickets' => $nr_tickets,
        ':booking_date' => $date,
        ':booking_time' => $time,
        ':is_approved' => false,
    ]);
    header('Location: home.php?booking=success');
    exit;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    header('Location: booking.php?error=booking_failed');
    exit;
}
?>