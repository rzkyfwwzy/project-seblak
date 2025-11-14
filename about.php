<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>About <?php echo SITE_NAME; ?></h1>
                    <p class="lead">Bringing authentic Indonesian seblak to your doorstep</p>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/about-hero.jpg" alt="About Seblak Mama Rafa" class="img-fluid rounded" onerror="this.src='https://via.placeholder.com/600x400?text=About+Seblak+Mama+Rafa'">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4">Our Story</h2>
                    <p class="lead mb-4">
                        For over 20 years, Mama Rafa has been serving the most authentic and delicious seblak in Bandung.
                        What started as a small family recipe has now become a beloved tradition for food lovers across Indonesia.
                    </p>
                    <p>
                        Our seblak is made with traditional recipes passed down through generations, using only the freshest
                        ingredients and authentic spices. Every bowl tells a story of passion, tradition, and the love of good food.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- What Makes Us Special -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">What Makes Us Special</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                        <h4>Fresh Ingredients</h4>
                        <p>We source our ingredients daily from local farmers and markets to ensure maximum freshness and flavor.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                        <h4>Traditional Recipes</h4>
                        <p>Our recipes have been perfected over decades, maintaining the authentic taste that our customers love.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h4>Made with Love</h4>
                        <p>Every dish is prepared with care and attention to detail, just like Mama Rafa would make it at home.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Meet Our Team</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="https://via.placeholder.com/150x150?text=Mama+Rafa" alt="Mama Rafa" class="rounded-circle mb-3" style="width: 150px; height: 150px;">
                            <h5>Mama Rafa</h5>
                            <p class="text-muted">Founder & Head Chef</p>
                            <p>With over 40 years of cooking experience, Mama Rafa is the heart and soul of our kitchen.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="https://via.placeholder.com/150x150?text=Team" alt="Our Team" class="rounded-circle mb-3" style="width: 150px; height: 150px;">
                            <h5>Our Dedicated Team</h5>
                            <p class="text-muted">Chefs & Staff</p>
                            <p>Our passionate team of chefs and staff work together to bring you the best seblak experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="mb-4">Ready to Try Our Seblak?</h2>
            <p class="lead mb-4">Experience the authentic taste of Indonesian seblak, made with love and tradition.</p>
            <a href="products.php" class="btn btn-light btn-lg">
                <i class="fas fa-shopping-bag"></i> Order Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Authentic Indonesian seblak made with traditional recipes and fresh ingredients.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                        <li><a href="products.php" class="text-white">Products</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-white">Faq</a></li>
                        <li><a href="terms.php" class="text-white">Terms</a></li>
                        <li><a href="privacy.php" class="text-white">Privacy</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-phone"></i> +62 123 456 789</p>
                    <p><i class="fas fa-envelope"></i> info@seblakmamarafa.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
