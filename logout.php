<?php
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
unset($_SESSION['user_id']);
unset($_SESSION['email']);
unset($_SESSION['role']);
header("Location: index.php"); // Redirect to homepage
exit();
?>
