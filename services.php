<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.html?error=login_required");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products & Services – BlockFreelance</title>
    <link rel="stylesheet" href="style.css">
    <script src="main.js" defer></script>
</head>
<body>
<script>
    window.isLoggedIn = true;
</script>

<header>
    <div class="logo-container">
    <a href="index.html" class="site-title">BlockFreelance</a>
</div>

   <nav>
        <a href="index.html">Home</a>
        <a href="services.php">Products/Services</a>
        <a href="inquiry.html">Inquiry Form</a>
    </nav>

    <div class="header-buttons">
        <a href="login.html" class="login" id="login-btn">Log In</a>
        <a href="signup.html" class="signup" id="signup-btn">Sign Up</a>
        <a href="logout.php" class="logout" id="logout-btn" style="display:none;">Log Out</a>
    </div>
</header>

<section class="content">
    <h2>Subscription Plans</h2>

    <div class="plan">
        <h3>Starter Plan</h3>
        <p>$29/month</p>
        <button onclick="addToCart('Starter Plan', 29)">Add to Cart</button>
    </div>

    <div class="plan">
        <h3>Professional Plan</h3>
        <p>$59/month</p>
        <button onclick="addToCart('Professional Plan', 59)">Add to Cart</button>
    </div>

    <div class="plan">
        <h3>Enterprise Plan</h3>
        <p>$129/month</p>
        <button onclick="addToCart('Enterprise Plan', 129)">Add to Cart</button>
    </div>

    <section class="cart-section">
        <h2>Your Selected Plan</h2>
        <div id="selected-plan"><p>No plan selected yet.</p></div>

        <h2>Your Cart</h2>
        <div id="cart-items"><p>No items in the cart.</p></div>

        <p id="cart-total"><strong>Total:</strong> USD 0</p>

        <form action="save_cart.php" method="POST">
            <input type="hidden" id="plan_name" name="plan_name">
            <input type="hidden" id="plan_price" name="plan_price">
            <button type="submit" class="btn-primary">Confirm Purchase</button>
            <button type="button" class="btn" onclick="clearCart()">Clear Cart</button>
        </form>
    </section>
</section>
<footer>
    Copyright © 2025 BlockFreelance by Samanta
</footer>

</body>
</html>
