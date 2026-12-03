<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require 'config.php';

    $error = '';
    $username = '';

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
                    $_SESSION['user_id'] = $data['id'];
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['role'] = $data['role'] ?? 'user';

                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Password incorrect";
                }
            } else {
                $error = "User not found!";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - PastaFasta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-signin {
            max-width: 380px;
            width: 100%;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body class="text-center">
    <div class="login d-flex align-items-center justify-content-center min-vh-100 px-3">
        <form class="form-signin p-4" action="login.php" method="post">
            <h1 class="h3 mb-3 font-weight-normal">Please log in</h1>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <label for="inputUsername" class="sr-only">Username</label>
            <input type="text" id="inputUsername" class="form-control mb-2" placeholder="Username" name="username" value="<?php echo htmlspecialchars($username); ?>" autocomplete="username" required autofocus>

            <label for="inputPassword" class="sr-only">Password</label>
            <input type="password" id="inputPassword" class="form-control mb-3" placeholder="Password" name="password" autocomplete="current-password" required>

            <button class="btn btn-lg btn-primary btn-block" type="submit" name="submit">Log in</button>

            <small class="d-block mt-3">Don't have an account? <a href="signup.php">Sign up</a></small>

            <p class="mt-4 mb-0 text-muted">PastaFasta &copy; <?php echo date("Y"); ?></p>
        </form>
    </div>
</body>
</html>