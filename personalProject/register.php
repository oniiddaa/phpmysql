<?php
    include_once('config.php');

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $tempPass = $_POST['password'] ?? '';
        $role = 'user'; // Change to 0 if your `role` column is an integer

        if (empty($username) || empty($email) || empty($tempPass)) {
            header("refresh:2;url=signup.php");
            echo "You need to fill all the fields";
            exit;
        } else {
            $password = password_hash($tempPass, PASSWORD_DEFAULT);

            $sql = "SELECT username FROM users WHERE username = :username LIMIT 1";
            $tempSQL = $conn->prepare($sql);
            $tempSQL->bindParam(':username', $username);
            $tempSQL->execute();

            if ($tempSQL->fetch()) {
                header("refresh:2;url=signup.php");
                echo "Username exists!";
                exit;
            } else {
                $sql = "INSERT INTO users (email, role, username, password) VALUES (:email, :role, :username, :password)";
                $insertSql = $conn->prepare($sql);

                $insertSql->bindParam(':email', $email);
                $insertSql->bindParam(':role', $role);
                $insertSql->bindParam(':username', $username);
                $insertSql->bindParam(':password', $password);

                $insertSql->execute();

                header("refresh:2;url=login.php");
                echo "Data saved successfully...";
                exit;
            }
        }
    }
?>