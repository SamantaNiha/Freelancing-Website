<?php
// filepath: /Applications/XAMPP/xamppfiles/htdocs/blockfreelance/logout.php
session_start();
session_destroy();
header('Location: index.html');
exit;
?>