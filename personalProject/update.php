<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once "config.php";

if (!isset($conn) || !($conn instanceof PDO)) {
    die("Database connection error: \$conn is not a valid PDO instance in config.php.");
}

$error = "";
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

if ($id <= 0) {
    header("Location: manage.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);

    if ($name === "" || $category === "" || $price <= 0) {
        $error = "Please fill in Name, Category, and a valid Price.";
    } else {
        $sql = "UPDATE pastas
                SET name = :name,
                    category = :category,
                    price = :price,
                    image = :image,
                    description = :description
                WHERE id = :id";

        $updateSql = $conn->prepare($sql);
        $updateSql->execute([
            ':name' => $name,
            ':category' => $category,
            ':price' => $price,
            ':image' => $image,
            ':description' => $description,
            ':id' => $id
        ]);

        header("Location: manage.php");
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM pastas WHERE id = :id");
$stmt->execute([':id' => $id]);
$pasta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pasta) {
    header("Location: manage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pasta | PastaFasta</title>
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
                <li><a href="manage.php" class="active">Manage Menu</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="menu-section">
    <div class="container">
        <h2 class="section-title">Edit Pasta Dish</h2>

        <?php if ($error !== ""): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="update.php?id=<?php echo (int)$pasta['id']; ?>" method="POST" class="order-form">
            <input type="hidden" name="id" value="<?php echo (int)$pasta['id']; ?>">

            <div class="form-group">
                <label for="name">Pasta Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($pasta['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($pasta['category']); ?>" required>
            </div>

            <div class="form-group">
                <label for="price">Price (€)</label>
                <input type="number" step="0.01" min="0.01" id="price" name="price" value="<?php echo htmlspecialchars($pasta['price']); ?>" required>
            </div>

            <div class="form-group">
                <label for="image">Image Path or URL</label>
                <input type="text" id="image" name="image" value="<?php echo htmlspecialchars($pasta['image']); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($pasta['description']); ?></textarea>
            </div>

            <button type="submit" name="update" class="btn-primary">Save Changes</button>
            <a href="manage.php" class="btn-reset">Cancel</a>
        </form>
    </div>
</section>

</body>
</html>