<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['id'], $_SESSION['username'], $_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

$userId = filter_var($_SESSION['id'], FILTER_VALIDATE_INT);
if (!$userId) {
    header('Location: login.php');
    exit;
}

$isAdmin = filter_var($_SESSION['is_admin'], FILTER_VALIDATE_BOOLEAN);
$username = $_SESSION['username'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

if ($isAdmin) {
    $sql = "
        SELECT
            bookings.id,
            movies.movie_name,
            users.email,
            bookings.nr_tickets,
            bookings.date,
            bookings.time,
            bookings.is_approved
        FROM bookings
        INNER JOIN movies ON movies.id = bookings.movie_id
        INNER JOIN users ON users.id = bookings.user_id
        ORDER BY bookings.date, bookings.time
    ";

    $statement = $conn->prepare($sql);
    $statement->execute();
} else {
    $sql = "
        SELECT
            movies.movie_name,
            users.email,
            bookings.nr_tickets,
            bookings.date,
            bookings.time,
            bookings.is_approved
        FROM bookings
        INNER JOIN movies ON movies.id = bookings.movie_id
        INNER JOIN users ON users.id = bookings.user_id
        WHERE bookings.user_id = :user_id
        ORDER BY bookings.date, bookings.time
    ";

    $statement = $conn->prepare($sql);
    $statement->execute([
        ':user_id' => $userId
    ]);
}

$bookings = $statement->fetchAll(PDO::FETCH_ASSOC);

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php">
            Welcome, <?= e($username) ?>
        </a>

        <a class="btn btn-outline-light" href="logout.php">
            Sign out
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 bg-light min-vh-100 p-3">
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link" href="home.php">Home</a>
                </li>

                <li class="nav-item mb-2">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>

                <?php if ($isAdmin): ?>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="list_movies.php">Movies</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item mb-2">
                    <a class="nav-link" href="bookings.php">Bookings</a>
                </li>
            </ul>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            <h1 class="mb-4">Movie Bookings</h1>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Movie Name</th>
                            <th>User Email</th>
                            <th>Tickets</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>

                            <?php if ($isAdmin): ?>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    No bookings found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?= e($booking['movie_name']) ?></td>
                                    <td><?= e($booking['email']) ?></td>
                                    <td><?= e($booking['nr_tickets']) ?></td>
                                    <td><?= e($booking['date']) ?></td>
                                    <td><?= e($booking['time']) ?></td>
                                    <td>
                                        <?php if ((int) $booking['is_approved'] === 1): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>

                                    <?php if ($isAdmin): ?>
                                        <td>
                                            <form
                                                method="POST"
                                                action="approve.php"
                                                class="d-inline"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= e($booking['id']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($csrfToken) ?>"
                                                >
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success"
                                                >
                                                    Approve
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="decline.php"
                                                class="d-inline"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= e($booking['id']) ?>"
                                                >
                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($csrfToken) ?>"
                                                >
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                >
                                                    Decline
                                                </button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>