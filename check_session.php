<?php
// filepath: /Applications/XAMPP/xamppfiles/htdocs/blockfreelance/check_session.php
session_start();

$isLoggedIn = isset($_SESSION['user_id']) ? true : false;

header('Content-Type: application/json');
echo json_encode(['isLoggedIn' => $isLoggedIn]);
?>