<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require 'config.php';

    $error = '';

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = "Fill all the fields";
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
                    $error = "Password incorrect";
                }
            } else {
                $error = "User not found!";
            }
        }

        if ($error !== '') {
            header("refresh:2;url=login.php");
        }
    } else {
        header("Location: login.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Status - PastaFasta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <?php if ($error !== ''): ?>
        <div class="login-status card shadow-sm p-4 text-center" style="max-width: 380px; width: 100%;">
            <div class="alert alert-danger mb-2" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <small class="text-muted">Redirecting back to login...</small>
        </div>
    <?php endif; ?>
</body>
</html>