<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur
if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Përcakto nëse është admin në mënyrë të sigurt
$isAdmin = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === 'true');

// Gjenero CSRF token nëse nuk ekziston
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Funksion ndihmës për mbrojtjen nga XSS
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// 3. Merr të dhënat e filmave vetëm nëse është admin
$movies_data = [];
if ($isAdmin) {
    $sql = "SELECT id, movie_name, movie_desc, movie_quality FROM movies";
    $selectMovies = $conn->prepare($sql);
    $selectMovies->execute();
    $movies_data = $selectMovies->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Movies</title>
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
                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="home.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="list_movies.php">Movies</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="bookings.php">Bookings</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <?php if ($isAdmin): ?>
                <h2>Movies</h2>
                <a href="movies.php" class="btn btn-primary mb-3">Add Movie</a>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Movie Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Quality</th>
                                <th scope="col">Update</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($movies_data)): ?>
                                <?php foreach ($movies_data as $movie_data): ?>
                                    <tr>
                                        <td><?php echo (int)$movie_data['id']; ?></td>
                                        <td><?php echo e($movie_data['movie_name']); ?></td>
                                        <td><?php echo e($movie_data['movie_desc']); ?></td>
                                        <td><?php echo e($movie_data['movie_quality']); ?></td>
                                        <td><a href="edit.php?id=<?php echo (int)$movie_data['id']; ?>">Update</a></td>
                                        <td>
                                            <!-- Fshirje e sigurt me POST dhe CSRF Token në vend të GET -->
                                            <form action="delete.php" method="POST" onsubmit="return confirm('A jeni i sigurt që doni ta fshini këtë filmin?');" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo (int)$movie_data['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                                <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No movies found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Ju nuk keni të drejta administrative për të parë këtë seksion.</div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script>
<script src="dashboard.js"></script>

</body>
</html>