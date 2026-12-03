<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

if (!isset($conn) || !($conn instanceof PDO)) {
    die("Database connection error: \$conn is not a valid PDO instance in config.php.");
}

// Handle Search & Category Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : "";

// Fetch distinct categories for filter dropdown
$categories = [];
$cat_stmt = $conn->query("SELECT DISTINCT category FROM pastas ORDER BY category ASC");
if ($cat_stmt) {
    $categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Build query safely with PDO prepared statement
$sql = "SELECT * FROM pastas WHERE 1=1";
$params = [];

if ($search !== "") {
    $sql .= " AND (name LIKE :search_name OR description LIKE :search_desc OR category LIKE :search_cat)";
    $like = "%" . $search . "%";
    $params[':search_name'] = $like;
    $params[':search_desc'] = $like;
    $params[':search_cat'] = $like;
}

if ($category_filter !== "" && $category_filter !== "All") {
    $sql .= " AND category = :category";
    $params[':category'] = $category_filter;
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all pasta names for the Quick Order dropdown
$all_pastas = [];
$all_stmt = $conn->query("SELECT name, price FROM pastas ORDER BY name ASC");
if ($all_stmt) {
    $all_pastas = $all_stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Customer Reviews Array
$reviews = [
    [
        "author" => "Elena M.",
        "rating" => "★★★★★",
        "comment" => "Best quick lunch spot in town! The Truffle Ravioli tastes like a five-star trattoria."
    ],
    [
        "author" => "Ardian K.",
        "rating" => "★★★★★",
        "comment" => "Fresh pasta cooked right in front of you in under 5 minutes. Carbonara is unbeatable."
    ],
    [
        "author" => "Sofia R.",
        "rating" => "★★★★★",
        "comment" => "Love building my own pasta bowl with fresh pesto and extra burrata. Super friendly staff!"
    ]
];

// Handle Quick Order Form & Save to MySQL
$order_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name']);
    $selected_pasta = trim($_POST['selected_pasta']);
    $quantity = (int)$_POST['quantity'];

    if ($customer_name !== "" && $selected_pasta !== "" && $quantity > 0) {
        $ins = $conn->prepare("INSERT INTO orders (customer_name, pasta_name, quantity) VALUES (:customer_name, :pasta_name, :quantity)");
        $ins->execute([
            ':customer_name' => $customer_name,
            ':pasta_name' => $selected_pasta,
            ':quantity' => $quantity
        ]);

        $safe_name = htmlspecialchars($customer_name);
        $safe_pasta = htmlspecialchars($selected_pasta);
        $order_message = "Grazie, <strong>$safe_name</strong>! Your order for <strong>$quantity x $safe_pasta</strong> is saved and being prepared.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PastaFasta | Fresh Handmade Pasta</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    
    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">Pasta<span>Fasta</span></a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="manage.php">Manage Menu (CRUD)</a></li>
                    <?php endif; ?>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="#order" class="btn-nav">Quick Order</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay">
            <div class="container hero-text">
                <span class="hero-tag">100% Fresh Daily Dough</span>
                <h1>Authentic Italian Pasta, Served Fast.</h1>
                <p>Handmade every morning with organic durum wheat and farm eggs. Cooked to order in under 5 minutes.</p>
                <div class="hero-buttons">
                    <a href="#menu" class="btn-primary">Explore Menu</a>
                    <a href="#order" class="btn-secondary">Order Pickup</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="steps-section">
        <div class="container">
            <h2 class="section-title">How PastaFasta Works</h2>
            <p class="section-subtitle">Restaurant quality without the restaurant wait</p>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Pick Your Pasta</h3>
                    <p>Choose from spaghetti, tagliatelle, penne, fettuccine, or stuffed ricotta ravioli made fresh every dawn.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Select Your Sauce</h3>
                    <p>From slow-cooked 6-hour Bolognese to vibrant basil pesto, every sauce is simmered in-house.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Tossed in 4 Minutes</h3>
                    <p>Our chefs flash-cook your pasta al dente, toss it in a hot pan with your sauce, and top with aged cheese.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section with Working Search & Category Filter -->
    <section id="menu" class="menu-section">
        <div class="container">
            <h2 class="section-title">Our Signature Dishes</h2>
            <p class="section-subtitle">Search by pasta type, sauce, or category</p>

            <!-- Search Form -->
            <form action="index.php#menu" method="GET" class="search-bar">
                <input
                    type="text"
                    name="search"
                    value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Search pasta (e.g., spaghetti, penne, truffle, pesto)..."
                >
                <select name="category">
                    <option value="All">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category_filter === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-primary">Search</button>
                <?php if ($search !== "" || ($category_filter !== "" && $category_filter !== "All")): ?>
                    <a href="index.php#menu" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (count($menu_items) > 0): ?>
                <div class="menu-grid">
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-card">
                            <div class="card-img">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <span class="badge"><?php echo htmlspecialchars($item['category']); ?></span>
                            </div>
                            <div class="card-body">
                                <div class="card-header">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <span class="price">€<?php echo number_format((float)$item['price'], 2); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars($item['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No pasta dishes matched "<?php echo htmlspecialchars($search); ?>"</h3>
                    <p>Try another pasta shape or <a href="index.php#menu">view the full menu</a>.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Custom Bowl Banner -->
    <section class="custom-banner">
        <div class="container custom-content">
            <div>
                <h2>Build Your Own Pasta Box — €8.90</h2>
                <p>Mix and match any fresh pasta shape, signature sauce, and 2 gourmet toppings (Burrata, Crispy Bacon, Roasted Mushrooms, or Chili Oil).</p>
            </div>
            <a href="#order" class="btn-primary">Order Now</a>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="reviews-section">
        <div class="container">
            <h2 class="section-title">What Pasta Lovers Say</h2>
            <p class="section-subtitle">Rated 4.9/5 by over 1,200 happy customers</p>
            <div class="reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="stars"><?php echo $review['rating']; ?></div>
                        <p>"<?php echo $review['comment']; ?>"</p>
                        <h4>— <?php echo $review['author']; ?></h4>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Quick Order Section -->
    <section id="order" class="order-section">
        <div class="container">
            <h2 class="section-title">Place a Pickup Order</h2>
            <p class="section-subtitle">Skip the line — your pasta will be piping hot when you arrive</p>

            <?php if ($order_message != ""): ?>
                <div class="alert-success">
                    <?php echo $order_message; ?>
                </div>
            <?php endif; ?>

            <form action="index.php#order" method="POST" class="order-form">
                <div class="form-group">
                    <label for="customer_name">Your Name</label>
                    <input type="text" id="customer_name" name="customer_name" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label for="selected_pasta">Choose Your Pasta</label>
                    <select id="selected_pasta" name="selected_pasta" required>
                        <?php foreach ($all_pastas as $p): ?>
                            <option value="<?php echo htmlspecialchars($p['name']); ?>">
                                <?php echo htmlspecialchars($p['name']); ?> (€<?php echo number_format((float)$p['price'], 2); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="10" required>
                </div>

                <button type="submit" name="place_order" class="btn-primary full-width">Send Order to Kitchen</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <h3>PastaFasta</h3>
                <p>Fresh handmade Italian pasta served fast every single day.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="manage.php">Manage Menu</a></li>
                    <?php endif; ?>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4>Opening Hours</h4>
                <p>Mon – Fri: 11:00 AM – 10:00 PM</p>
                <p>Sat – Sun: 12:00 PM – 11:00 PM</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> PastaFasta. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>