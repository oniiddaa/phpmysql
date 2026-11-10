<?php
session_start();
include_once('config.php');

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Kontrollo nëse fushat janë boshe
    if (empty($username) || empty($password)) {
        echo "Ju lutemi plotësoni të gjitha fushat.";
    } else {
        // Përdorimi i prepared statement
        $sql = "SELECT id, emri, username, email, password, is_admin FROM users WHERE username = :username";
        $selectUser = $conn->prepare($sql);
        $selectUser->bindParam(":username", $username);
        $selectUser->execute();
        $data = $selectUser->fetch(PDO::FETCH_ASSOC);

        // Verifikimi i përdoruesit dhe fjalëkalimit me mesazh të unifikuar sigurie
        if ($data && password_verify($password, $data['password'])) {
            // Rigjenerimi i ID-së së sesionit për mbrojtje nga Session Fixation
            session_regenerate_id(true);

            // Ruajtja e të dhënave në sesion
            $_SESSION['id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['emri'] = $data['emri'];
            $_SESSION['is_admin'] = $data['is_admin'];

            // Ridrejtimi dhe ndalimi i ekzekutimit të mëtejshëm
            header('Location: dashboard.php');
            exit();
        } else {
            // Mesazh i unifikuar për të mos lejuar zbulimin e llogarive
            echo "Username ose fjalëkalimi është i gabuar.";
        }
    }
}
?>