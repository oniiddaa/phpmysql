<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur dhe është administrator
if (empty($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit();
}

// 2. Valido dhe merr ID-në e përdoruesit në mënyrë të sigurt
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID e pavlefshme e përdoruesit.");
}
$id = (int)$_GET['id'];

// 3. Merr të dhënat e përdoruesit nga databaza duke përdorur prepared statement
$sql = "SELECT * FROM users WHERE id = :id";
$selectUser = $conn->prepare($sql);
$selectUser->bindParam(':id', $id, PDO::PARAM_INT);
$selectUser->execute();
$user_data = $selectUser->fetch(PDO::FETCH_ASSOC);

if (!$user_data) {
    die("Përdoruesi nuk u gjet.");
}

// Funksion ndihmës për mbrojtjen nga XSS
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Welcome to dashboard <?php echo e($_SESSION['username']); ?></a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <input class="form-control form-control-dark w-50" type="text" placeholder="Search" aria-label="Search">
    <div class="navbar-nav">
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="logout.php">Sign out</a>
        </div>
    </div>
</header>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <h2>Edit user's details</h2>
            <div class="table-responsive">
                <form action="updateUsers.php" method="post">
                    <div class="form-floating mb-3">
                        <input readonly type="number" class="form-control" id="userId" placeholder="Id" name="id" value="<?php echo e($user_data['id']); ?>">
                        <label for="userId">Id</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="userEmri" placeholder="Emri" name="emri" value="<?php echo e($user_data['emri']); ?>" required>
                        <label for="userEmri">Emri</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="userUsername" placeholder="Username" name="username" value="<?php echo e($user_data['username']); ?>" required>
                        <label for="userUsername">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="userEmail" placeholder="Email" name="email" value="<?php echo e($user_data['email']); ?>" required>
                        <label for="userEmail">Email</label>
                    </div>
                    <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit">Change</button>
                </form>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script>
<script src="dashboard.js"></script>

</body>
</html>