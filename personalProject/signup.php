<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - PastaFasta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="text-center bg-light">
    <div class="signup d-flex align-items-center min-vh-100">
        <form class="form-signin w-100 mx-auto p-4" style="max-width: 380px;" action="register.php" method="post">
            <h1 class="h3 mb-3 font-weight-normal">Please sign up</h1>

            <label for="inputName" class="sr-only">Name</label>
            <input type="text" id="inputName" class="form-control mb-2" placeholder="Name" name="name" autocomplete="given-name" required autofocus>

            <label for="inputSurname" class="sr-only">Surname</label>
            <input type="text" id="inputSurname" class="form-control mb-2" placeholder="Surname" name="surname" autocomplete="family-name" required>

            <label for="inputUsername" class="sr-only">Username</label>
            <input type="text" id="inputUsername" class="form-control mb-2" placeholder="Username" name="username" autocomplete="username" required>

            <label for="inputEmail" class="sr-only">Email</label>
            <input type="email" id="inputEmail" class="form-control mb-2" placeholder="Email" name="email" autocomplete="email" required>

            <label for="inputPassword" class="sr-only">Password</label>
            <input type="password" id="inputPassword" class="form-control mb-3" placeholder="Password" name="password" autocomplete="new-password" required>

            <button class="btn btn-lg btn-primary btn-block" type="submit" name="submit">Sign up</button>

            <small class="d-block mt-3">Already have an account? <a href="login.php">Log in</a></small>

            <p class="mt-5 mb-3 text-muted">PastaFasta &copy; <?php echo date("Y"); ?></p>
        </form>
    </div>
</body>
</html>