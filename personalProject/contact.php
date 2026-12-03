<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$feedback = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($message)) {
        $feedback = "Thank you, <strong>$name</strong>! Your message regarding <em>$subject</em> has been received. Our team will reply to <strong>$email</strong> shortly.";
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | PastaFasta</title>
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
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                    <li><a href="index.php#order" class="btn-nav">Quick Order</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Get in Touch</h1>
            <p>Questions, catering requests, or feedback? We'd love to hear from you.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container contact-grid">

            <!-- Left Column: Info Cards -->
            <div class="contact-info">
                <h2>Visit Our Shop</h2>
                <p class="info-intro">Drop by for a fresh bowl of pasta or reach out to us directly using the details below.</p>

                <div class="info-item">
                    <h4>📍 Location</h4>
                    <p>124 Garibaldi Street, City Center</p>
                </div>

                <div class="info-item">
                    <h4>📞 Phone</h4>
                    <p>+383 44 123 456</p>
                </div>

                <div class="info-item">
                    <h4>✉️ Email</h4>
                    <p>hello@pastafasta.com</p>
                </div>

                <div class="info-item">
                    <h4>🕒 Opening Hours</h4>
                    <p>Mon – Fri: 11:00 AM – 10:00 PM<br>Sat – Sun: 12:00 PM – 11:00 PM</p>
                </div>
            </div>

            <!-- Right Column: Contact Form -->
            <div class="contact-form-box">
                <h2>Send Us a Message</h2>

                <?php if ($feedback != ""): ?>
                    <div class="alert-success"><?php echo $feedback; ?></div>
                <?php endif; ?>

                <?php if ($error != ""): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" placeholder="Your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Topic</label>
                        <select id="subject" name="subject">
                            <option value="General Inquiry">General Inquiry</option>
                            <option value="Event Catering">Event Catering</option>
                            <option value="Allergy & Dietary Info">Allergy & Dietary Info</option>
                            <option value="Feedback">Feedback</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>

                    <button type="submit" class="btn-primary full-width">Send Message</button>
                </form>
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