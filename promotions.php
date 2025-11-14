<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Promotions & Discounts</title>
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
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="testimonials.php">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link active" href="promotions.php">Promotions</a></li>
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

    <!-- Hero Section -->
    <section class="hero bg-success text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold">Special Promotions & Discounts</h1>
                    <p class="lead">Don't miss out on our limited-time offers and exclusive deals!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Current Promotions Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Current Offers</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-success">
                        <div class="card-header bg-success text-white">
                            <h4 class="card-title mb-0"><i class="fas fa-percentage"></i> 20% Off First Order</h4>
                        </div>
                        <div class="card-body">
                            <p class="card-text">New customers get 20% off their first purchase! Use code <strong>WELCOME20</strong> at checkout.</p>
                            <p class="text-muted">Valid until December 31, 2023</p>
                            <a href="products.php" class="btn btn-success">Shop Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-primary">
                        <div class="card-header bg-primary text-white">
                            <h4 class="card-title mb-0"><i class="fas fa-gift"></i> Buy One Get One Free</h4>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Buy any seblak and get the second one free! Perfect for sharing with friends.</p>
                            <p class="text-muted">Valid on all regular-priced items</p>
                            <a href="products.php" class="btn btn-primary">View Products</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h4 class="card-title mb-0"><i class="fas fa-fire"></i> Spicy Week Special</h4>
                        </div>
                        <div class="card-body">
                            <p class="card-text">All extra spicy variants are 15% off this week! For the heat lovers out there.</p>
                            <p class="text-muted">Valid October 16-22, 2023</p>
                            <a href="products.php?category=extra-spicy" class="btn btn-warning">Get Spicy</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-info">
                        <div class="card-header bg-info text-white">
                            <h4 class="card-title mb-0"><i class="fas fa-users"></i> Family Pack Deal</h4>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Order 3 or more seblak and save 25% on the total order! Great for family gatherings.</p>
                            <p class="text-muted">Minimum 3 items required</p>
                            <a href="products.php" class="btn btn-info">Family Deals</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Promo Codes Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4">Available Promo Codes</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Promo Code</th>
                                    <th>Description</th>
                                    <th>Discount</th>
                                    <th>Valid Until</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>WELCOME20</strong></td>
                                    <td>New customer discount</td>
                                    <td>20% off</td>
                                    <td>Dec 31, 2023</td>
                                </tr>
                                <tr>
                                    <td><strong>SPICY15</strong></td>
                                    <td>Extra spicy items</td>
                                    <td>15% off</td>
                                    <td>Oct 22, 2023</td>
                                </tr>
                                <tr>
                                    <td><strong>FAMILY25</strong></td>
                                    <td>3+ items order</td>
                                    <td>25% off</td>
                                    <td>Nov 30, 2023</td>
                                </tr>
                                <tr>
                                    <td><strong>FLASH10</strong></td>
                                    <td>Limited time offer</td>
                                    <td>10% off</td>
                                    <td>Oct 20, 2023</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <p class="text-muted">Enter promo codes at checkout to apply discounts automatically.</p>
                <a href="checkout.php" class="btn btn-success btn-lg">Go to Checkout</a>
            </div>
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
                        <li><a href="testimonials.php" class="text-white">Testimonials</a></li>
                        <li><a href="blog.php" class="text-white">Blog</a></li>
                        <li><a href="promotions.php" class="text-white">Promotions</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-white">FAQ</a></li>
                        <li><a href="terms.php" class="text-white">Terms</a></li>
                        <li><a href="privacy.php" class="text-white">Privacy</a></li>
                    </ul>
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
