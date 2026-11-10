<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur dhe është administrator
if (empty($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    // 2. Valido ID-në që të jetë numër i plotë
    if (!isset($_POST['id']) || !filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
        die("ID e pavlefshme.");
    }

    $id = (int)$_POST['id'];
    $emri = trim($_POST['emri']);
    $username = trim($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        die("Adresa e email-it është e pavlefshme.");
    }

    // 3. Përditëso të dhënat duke hequr `id=:id` të panevojshme nga pjesa SET
    $sql = "UPDATE users SET emri = :emri, username = :username, email = :email WHERE id = :id";

    $prep = $conn->prepare($sql);
    $prep->bindParam(':id', $id, PDO::PARAM_INT);
    $prep->bindParam(':emri', $emri);
    $prep->bindParam(':username', $username);
    $prep->bindParam(':email', $email);
    
    $prep->execute();
    
    // 4. Ridrejto dhe ndalo ekzekutimin
    header("Location: dashboard.php");
    exit();
}
?>