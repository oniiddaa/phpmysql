<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// Only allow logged-in admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (!isset($conn) || !($conn instanceof PDO)) {
    die("Database connection error: \$conn is not a valid PDO instance in config.php.");
}

$message = isset($_GET['added']) ? "Pasta dish added successfully!" : "";
$error = "";

// CREATE: Add a new pasta dish
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_pasta'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);

    if ($name !== "" && $category !== "" && $price > 0) {
        $stmt = $conn->prepare("
            INSERT INTO pastas (name, category, price, description, image)
            VALUES (:name, :category, :price, :description, :image)
        ");
        $stmt->execute([
            ':name' => $name,
            ':category' => $category,
            ':price' => $price,
            ':description' => $description,
            ':image' => $image
        ]);
        header("Location: manage.php?added=1");
        exit;
    } else {
        $error = "Please fill in Name, Category, and a valid Price.";
    }
}

// READ: Fetch all pastas (with optional search)
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("
        SELECT * FROM pastas
        WHERE name LIKE :search_name OR category LIKE :search_cat
        ORDER BY id DESC
    ");
    $stmt->execute([
        ':search_name' => $like,
        ':search_cat' => $like
    ]);
} else {
    $stmt = $conn->query("SELECT * FROM pastas ORDER BY id DESC");
}
$pastas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu | PastaFasta</title>
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/manage.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">Pasta<span>Fasta</span></a>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#menu">View Menu</a></li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="manage.php" class="active">Manage Menu</a></li>
                <?php endif; ?>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="menu-section">
    <div class="container">
        <h2 class="section-title">Manage Pasta Menu</h2>

        <?php if ($message !== ""): ?>
            <div class="alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- CREATE FORM -->
        <form action="manage.php" method="POST" class="order-form" style="margin-bottom: 40px;">
            <h3>Add New Pasta Dish</h3>
            <div class="form-group">
                <label for="name">Pasta Name</label>
                <input type="text" id="name" name="name" placeholder="e.g., Truffle Tagliatelle" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="e.g., Classic, Creamy, Vegetarian" required>
            </div>
            <div class="form-group">
                <label for="price">Price (€)</label>
                <input type="number" id="price" step="0.01" min="0.01" name="price" placeholder="11.50" required>
            </div>
            <div class="form-group">
                <label for="image">Image Path or URL</label>
                <input type="text" id="image" name="image" placeholder="images/truffle.jpg">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" placeholder="Fresh handmade pasta with..."></textarea>
            </div>
            <button type="submit" nam