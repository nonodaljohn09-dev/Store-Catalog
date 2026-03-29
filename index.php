<?php
// Fix: Ensure these paths match your folder structure exactly
include './data/stock.php';
include './includes/collect-and-print-data.php';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soccer World</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="index.php">Soccer World</a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Select Product
                    </a>
                    <div class="dropdown-menu" aria-labelledby="productsDropdown">
                        <a class="dropdown-item" href="index.php?data-prod=ts">T-Shirts</a>
                        <a class="dropdown-item" href="index.php?data-prod=sb">Soccer Balls</a>
                        <a class="dropdown-item" href="index.php?data-prod=ss">Soccer Shoes</a>
                        <a class="dropdown-item" href="index.php">All Products</a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <header class="jumbotron jumbotron-fluid mb-0">
        <div class="container text-center d-flex flex-column align-items-center">
            <h1>Soccer World</h1>
            <p class="lead">Your one-stop shop for soccer shirts, balls, and shoes.</p>
            <hr class="my-4 w-50">
            <p>Browse our collection and filter products by category using the navigation menu above.</p>
            <a class="btn btn-primary btn-lg" href="#products-section" role="button">Shop Now</a>
        </div>
    </header>

    <main class="container my-5" id="products-section">
        <div class="row">
            <div class="container-fluid text-center">
                <h2 id="catalog" class="mb-4">Products</h2>
            </div>
            
            <?php printHTML(); ?>
        </div>
    </main>

    <footer class="container-fluid py-4 bg-light border-top">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Soccer World</strong></p>
                    <p>We provide quality soccer apparel and gear for players and fans.</p>
                    <p>&copy; 2026 Soccer World. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-right footer-socials">
                <p><strong>Social Media</strong></p>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
                <a href="#">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>