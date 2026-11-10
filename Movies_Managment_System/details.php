<?php
session_start();
include_once('config.php');

// 1. Kontrollo nëse përdoruesi është i kyçur
if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Valido dhe merr ID-në e filmit në mënyrë të sigurt
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("ID e pavlefshme e filmit.");
}
$id = (int)$_GET['id'];
$_SESSION['movie_id'] = $id;

// 3. Merr të dhënat e filmit nga databaza duke përdorur prepared statement
$sql = "SELECT * FROM movies WHERE id = :id";
$selectMovie = $conn->prepare($sql);
$selectMovie->bindParam(":id", $id, PDO::PARAM_INT);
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
    <title>Book Movie - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        .form-floating {
            margin: 20px 0;
        }
    </style>
</head>
<body>

<header>
    <div class="collapse bg-dark" id="navbarHeader">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-md-7 py-4">
                    <h4 class="text-white">About</h4>
                    <p class="text-muted">Add some information about the album below, the author, or any other background context.</p>
                </div>
                <div class="col-sm-4 offset-md-1 py-4">
                    <h4 class="text-white">Contact</h4>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Follow on Twitter</a></li>
                        <li><a href="#" class="text-white">Like on Facebook</a></li>
                        <li><a href="#" class="text-white">Email me</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a href="#" class="navbar-brand d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true" class="me-2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                <strong>Album</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</header>
 
<section class="py-5 text-center container">
    <div class="row py-lg-5">
        <div class="col-lg-6 col-md-8 mx-auto">
            <h1 class="fw-light">Book your ticket</h1>
            <p class="lead text-muted">You can book your ticket by filling out the form below</p>
        </div>
    </div>
</section>

<div class="album py-5 bg-light">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-6">
                        <div class="white-box text-center" style="width: 100%; height: 100%;">
                            <img src="movie_images/<?php echo e($movie_data['movie_image']); ?>" class="img-responsive" style="width: 70%; height: 90%;" alt="Movie Image">
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-6">
                        <h4 class="box-title mt-5"><?php echo e($movie_data['movie_name']); ?></h4>
                        <p><?php echo e($movie_data['movie_desc']); ?></p>
                        
                        <form action="book.php" method="post">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="nrTicketsInput" placeholder="Number of tickets" name="nr_tickets" min="1" required>
                                <label for="nrTicketsInput">Number of tickets</label>
                            </div>
                            <div class="form-floating">
                                <input type="date" class="form-control" id="dateInput" placeholder="Date" name="date" required>
                                <label for="dateInput">Date</label>
                            </div>
                            <div class="form-floating">
                                <select name="time" class="form-control" id="timeSelect" required>
                                    <option value="12:00">12:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="17:00">17:00</option>
                                    <option value="19:00">19:00</option>
                                </select>
                                <label for="timeSelect">Time</label>
                            </div>
                            <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit">Book</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>