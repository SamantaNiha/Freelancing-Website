<?php
include "db_connect.php";

$plan_name = isset($_POST["plan_name"]) ? $_POST["plan_name"] : '';

$plan_price = isset($_POST["plan_price"]) ? $_POST["plan_price"] : '';

// Use prepared statement to avoid injection
$stmt = $conn->prepare("INSERT INTO cart_orders (plan_name, plan_price) VALUES (?, ?)");
$stmt->bind_param("ss", $plan_name, $plan_price);

if ($stmt->execute()) {
    echo "<h2>Your purchase has been recorded successfully.</h2>";
    echo "<p>You selected: <strong>" . htmlspecialchars($plan_name) . "</strong></p>";
    echo "<p>Prices: <strong>" . htmlspecialchars($plan_price) . "</strong></p>";
    echo "<a href='services.php'>Back to Services</a>";
} else {
    echo "Database Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
