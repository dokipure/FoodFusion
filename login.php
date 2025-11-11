<?php
session_start();
require 'includes/config.php'; // Database connection

if (isset($_GET['registered'])) {
    $success_message = "Registration successful! Please log in with your new account.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
             
    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT user_id, password, role FROM users WHERE email = ?");
    if (!$stmt) {
        $error_message = "Database error. Please try again later.";
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $hashed_password, $role);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // session variables
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;

            // Redirect users correctly
            if ($role === 'admin') {
                header("Location: admin-dashboard.php");
            } else {
                // After successful login
                if(isset($_POST['redirect'])) {
                    header("Location: " . $_POST['redirect']);
                } elseif(isset($_SERVER['HTTP_REFERER'])) {
                    // Get the referring page URL
                    $referer = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH);
                    // Only redirect if it's from our site
                    if(strpos($referer, '.php') !== false) {
                        header("Location: " . $referer);
                    } else {
                        header("Location: index.php");
                    }
                } else {
                    header("Location: index.php");
                }
            }
            exit(); 
        } else {
            $error_message = "Invalid email or password. Please try again.";
        }
    } else {
        $error_message = "Invalid email or password. Please try again.";
    }

    $stmt->close();
}

$conn->close(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodFusion</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="login-form">
            <h2>Login to FoodFusion</h2>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <?php
            // Preserve redirect URL if present
            if (isset($_GET['redirect'])) {
                $redirect_url = htmlspecialchars($_GET['redirect']);
                echo '<input type="hidden" name="redirect" value="' . $redirect_url . '">';
            }
            ?>

            <button type="submit" class="btn-login">Login</button>
            <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
