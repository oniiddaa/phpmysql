<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur dhe është administrator
if (empty($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit();
}

// 2. Valido dhe merr ID-në e filmit në mënyrë të sigurt
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID e pavlefshme e filmit.");
}
$id = (int)$_GET['id'];

// 3. Merr të dhënat e filmit nga databaza duke përdorur prepared statement
$sql = "SELECT * FROM movies WHERE id = :id";
$selectMovie = $conn->prepare($sql);
$selectMovie->bindParam(':id', $id, PDO::PARAM_INT);
$selectMovie->execute();
$movie_data = $selectMovie->fetch(PDO::FETCH_ASSOC);

if (!$movie_data) {
    die("Filmi nuk u gjet.");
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
    <title>Edit Movie - Dashboard</title>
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

            <h2>Edit movie's details</h2>
            <div class="table-responsive">
                <form action="update.php" method="post">
                    <div class="form-floating mb-3">
                        <input readonly type="text" class="form-control" id="movieId" placeholder="id" name="id" value="<?php echo e($movie_data['id']); ?>">
                        <label for="movieId">ID</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="movieName" placeholder="movie_name" name="movie_name" value="<?php echo e($movie_data['movie_name']); ?>" required>
                        <label for="movieName">Movie Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="movieDesc" placeholder="Movie Description" name="movie_desc" value="<?php echo e($movie_data['movie_desc']); ?>" required>
                        <label for="movieDesc">Movie Description</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="movieQuality" placeholder="Movie Quality" name="movie_quality" value="<?php echo e($movie_data['movie_quality']); ?>" required>
                        <label for="movieQuality">Movie Quality</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="number" step="0.1" class="form-control" id="movieRating" placeholder="Movie Rating" name="movie_rating" value="<?php echo e($movie_data['movie_rating']); ?>" required>
                        <label for="movieRating">Movie Rating</label>
                    </div>

                    <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit1">Update</button>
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