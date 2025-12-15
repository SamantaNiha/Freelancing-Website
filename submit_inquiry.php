<?php
include 'db_connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$user_type = $_POST['user_type'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries (name, email, user_type, message)
        VALUES ('$name', '$email', '$user_type', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Thank you! Your inquiry has been submitted.</h2>";
    echo "<a href='index.html'>Return Home</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
