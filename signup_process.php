<?php
include 'db_connect.php'; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $user_id = $_POST['user_id'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check duplicates
    $check = $conn->prepare("SELECT * FROM users WHERE email=? OR user_id=?");
    $check->bind_param("ss", $email, $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "Error: Email or User ID already exists. <a href='signup.html'>Try Again</a>";
        exit;
    }

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, user_id, address, phone, password)
                            VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss", $full_name, $email, $user_id, $address, $phone, $password);

    if ($stmt->execute()) {
        echo "Account created successfully! <a href='login.html'>Log In</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
