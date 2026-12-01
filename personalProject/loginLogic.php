<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require 'config.php';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            header("refresh:2;url=login.php");
            echo "Fill all the fields";
            exit;
        } else {
            $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data) {
                if (password_verify($password, $data['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['username'] = $data['username'];
                    header("Location: index.php");
                    exit;
                } else {
                    header("refresh:2;url=login.php");
                    echo "Password incorrect";
                    exit;
                }
            } else {
                header("refresh:2;url=login.php");
                echo "User not found!";
                exit;
            }
        }
    }
?>