<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur dhe është administrator
if (empty($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit1'])) {
    // 2. Valido ID-në që të jetë numër i plotë
    if (!isset($_POST['id']) || !filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
        die("ID e pavlefshme.");
    }

    $id = (int)$_POST['id'];
    $movie_name = trim($_POST['movie_name']);
    $movie_desc = trim($_POST['movie_desc']);
    $movie_quality = trim($_POST['movie_quality']);
    $movie_rating = filter_var($_POST['movie_rating'], FILTER_VALIDATE_FLOAT);

    // 3. Përditëso të dhënat duke hequr `id=:id` të panevojshme nga pjesa SET
    $sql = "UPDATE movies SET movie_name = :movie_name, movie_desc = :movie_desc, movie_quality = :movie_quality, movie_rating = :movie_rating WHERE id = :id";

    $prep = $conn->prepare($sql);
    $prep->bindParam(':id', $id, PDO::PARAM_INT);
    $prep->bindParam(':movie_name', $movie_name);
    $prep->bindParam(':movie_desc', $movie_desc);
    $prep->bindParam(':movie_quality', $movie_quality);
    $prep->bindParam(':movie_rating', $movie_rating);
    
    $prep->execute();
    
    // 4. Ridrejto dhe ndalo ekzekutimin
    header("Location: dashboard.php");
    exit();
}
?>