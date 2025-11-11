<?php
session_start();
require 'includes/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars(trim($_POST['first_name']));
    $last_name = htmlspecialchars(trim($_POST['last_name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = password_hash(trim($_POST['password']), PASSWORD_ARGON2ID);
    $role = "user";

    try {
        // Check if email exists
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        if (!$check_stmt) {
            throw new Exception("Preparation failed: " . $conn->error);
        }
        
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $_SESSION['error_message'] = "Email already exists. Please login instead.";
            header("Location: index.php");
            exit();
        }
        $check_stmt->close();

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Preparation failed: " . $conn->error);
        }

        $stmt->bind_param("sssss", $first_name, $last_name, $email, $password, $role);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Registration successful! Please login.";
            $_SESSION['registered_email'] = $email;
            
            // Auto-login after registration
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $first_name;

            header("Location: index.php");
            exit();
        } else {
            throw new Exception("Execution failed: " . $stmt->error);
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Registration failed: " . $e->getMessage();
        header("Location: index.php");
        exit();
    }
}

$conn->close();
?>