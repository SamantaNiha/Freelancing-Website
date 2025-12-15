<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find user by user_id OR username
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id=? OR email=?");
    $stmt->bind_param("ss", $user_id, $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_id'] = $user['id'];

            header("Location: index.html");
            exit;
        } else {
            echo "Incorrect password. <a href='login.html'>Try Again</a>";
        }
    } else {
        echo "User not found. <a href='login.html'>Try Again</a>";
    }

    $stmt->close();
    $conn->close();
}
?>
