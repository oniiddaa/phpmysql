<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$values = [
    [
        "title" => "Made Fresh at 6:00 AM",
        "desc" => "We never use dried boxed pasta. Every morning our pasta makers mix organic semolina flour and free-range eggs."
    ],
    [
        "title" => "Zero Artificial Additives",
        "desc" => "Our sauces are made from vine-ripened San Marzano tomatoes, extra virgin olive oil, and fresh herbs."
    ],
    [
        "title" => "Fast & Affordable",
        "desc" => "Great Italian food shouldn't cost a fortune or take two hours. We serve gourmet bowls in under 5 minutes."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | PastaFasta</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">Pasta<span>Fasta</span></a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#menu">Menu</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="manage.php">Manage Menu</a></li>
                    <?php endif; ?>
                    <li><a href="about.php" class="active">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="index.php#order" class="btn-nav">Quick Order</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Banner -->
    <section class="page-header">
        <div class="container">
            <h1>Our Story & Craft</h1>
            <p>Bringing traditional Italian pasta-making into the fast-casual world.</p>
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container story-grid">
            <div class="story-image">
                <!-- Replace with "images/fresh-dough.jpg" -->
                <img src="https://images.unsplash.com/photo-1556761223-4c4282c73f77?auto=format&fit=crop&w=800&q=80" alt="Making fresh pasta dough">
            </div>
            <div class="story-text">
                <span class="subtitle-tag">Est. 2021</span>
                <h2>Born From a Love of Real Pasta</h2>
                <p><strong>PastaFasta</strong> started with a simple question: <em>Why is fast food always burgers and fries, when fresh pasta takes only 3 minutes to boil?</em></p>
                <p>Our founders traveled across Bologna and Naples to master traditional bronze-die pasta extrusion and classic regional sauces. Today, our open kitchens let you watch our chefs knead, cut, and toss your meal right before your eyes.</p>
                <div class="stats-row">
                    <div class="stat-box">
                        <h3>150kg+</h3>
                        <span>Fresh Pasta Daily</span>
                    </div>
                    <div class="stat-box">
                        <h3>4 Min</h3>
                        <span>Average Cook Time</span>
                    </div>
                    <div class="stat-box">
                        <h3>100%</h3>
                        <span>Natural Ingredients</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="section-title">What We Stand For</h2>
            <p class="section-subtitle">Three simple rules we follow in every kitchen</p>
            <div class="values-grid">
                <?php foreach ($values as $val): ?>
                    <div class="value-card">
                        <h3><?php echo $val['title']; ?></h3>
                        <p><?php echo $val['desc']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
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