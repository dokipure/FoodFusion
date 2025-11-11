<?php
session_start(); 
require 'includes/config.php'; // Include your database connection

// Add this right after require 'includes/config.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user_id from session
// Replace the current session check with this code
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    // Don't redirect, just set a flag to show modal
    $show_login_modal = true;
} else {
    $show_login_modal = false;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address.');</script>";
        exit();
    }

    // Email settings
    $to = "your-email@example.com";
    $subject = "New Contact Form Submission";
    $headers = "From: $email\r\nReply-To: $email";

    // First save to database, then send email
    $sql = "INSERT INTO contact_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->bind_param("isss", $user_id, $name, $email, $message)) {
        if ($stmt->execute()) {
            // Database insert successful, now send email
            if (mail($to, $subject, $message, $headers)) {
                echo "<script>alert('Message sent successfully!'); window.location.href='contact.php';</script>";
            } else {
                echo "<script>alert('Message saved but email sending failed.');</script>";
            }
        } else {
            echo "<script>alert('Error saving message: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('Error preparing statement: " . $conn->error . "');</script>";
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FoodFusion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="brp/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">FoodFusion</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="resources.php">Culinary Resources</a></li>
                <li><a href="educational.php">Educational Resources</a></li>
            </ul>
            <button id="joinUsBtn">Join Us</button>
        </nav>
    </header>

    <main>
    <section class="contact-section">
    <h1>Contact Us</h1>
    <p>Have questions, feedback, or a recipe request? We'd love to hear from you!</p>
    
    <form action="contact.php" method="POST" id="contactForm">
    <div class="form-group">
        <input type="text" name="name" placeholder="Your Name" required 
               pattern="[A-Za-z\s]{2,50}" title="Please enter a valid name">
        <span class="error-message">Please enter a valid name (2-50 characters)</span>
    </div>

    <div class="form-group">
        <input type="email" name="email" placeholder="Your Email" required>
        <span class="error-message">Please enter a valid email address</span>
    </div>

    <div class="form-group">
        <textarea name="message" placeholder="Your Message" required 
                  minlength="10" maxlength="500"></textarea>
        <span class="error-message">Message must be between 10 and 500 characters</span>
    </div>

    <button type="submit">Send Message</button>
</form>

    <div id="successMessage" style="display: none;">
        Message sent successfully! We'll get back to you soon.
    </div>
</section>
    </main>

    <div id="joinUsModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Login</h2>

        
            <div id="loginForm">
                <form action="login.php" method="POST">
                    <input type="hidden" name="redirect" value="contact.php">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Login</button>
                </form>
                <p>Don't have an account? <a href="#" id="showSignUp">Sign up here</a>.</p>
            </div>
            <div id="signUpForm" style="display: none;">
                <form action="register.php" method="POST">
                    <input type="hidden" name="redirect" value="contact.php">
                    <input type="text" name="first_name" placeholder="First Name" required>
                    <input type="text" name="last_name" placeholder="Last Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Create Account</button>
                </form>
                <p>Already have an account? <a href="#" id="showLogin">Sign in here</a>.</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 FoodFusion. All rights reserved.</p>
        <a href="privacy.php">Privacy Policy</a> | <a href="cookies.php">Cookie Policy</a>
        <div class="social-media">
    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook fa-2x"></i></a>
    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter fa-2x"></i></a>
    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram fa-2x"></i></a>
</div>
    </footer>
   
    <script>
// Modal Elements
var modal = document.getElementById("joinUsModal");
var btn = document.getElementById("joinUsBtn");
var closeBtn = document.querySelector(".close");
var showSignUp = document.getElementById("showSignUp");
var showLogin = document.getElementById("showLogin");
var loginForm = document.getElementById("loginForm");
var signUpForm = document.getElementById("signUpForm");
var modalTitle = document.getElementById("modalTitle");

// Open modal when clicking "Join Us"
btn.onclick = function() {
    modal.style.display = "block";
};

// Close modal when clicking "X"
closeBtn.onclick = function() {
    modal.style.display = "none";
};

// Close modal when clicking outside of it
window.onclick = function(event) {
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

// Toggle to Sign Up form
showSignUp.onclick = function(event) {
    event.preventDefault();
    loginForm.style.display = "none";
    signUpForm.style.display = "block";
    modalTitle.innerText = "Sign Up";
};

// Toggle to Login form
showLogin.onclick = function(event) {
    event.preventDefault();
    signUpForm.style.display = "none";
    loginForm.style.display = "block";
    modalTitle.innerText = "Login";
};
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if ($show_login_modal): ?>
    modal.style.display = "block";
    <?php endif; ?>
});

// Modify the window.onclick handler
window.onclick = function(event) {
    if (event.target === modal) {
        modal.style.display = "none";
        if (!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
            window.location.href = 'contact.php';
        }
    }
};

// Modify the closeBtn handler
closeBtn.onclick = function() {
    modal.style.display = "none";
    if (!<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
        window.location.href = 'contact.php';
    }
};
</script>

<script>
// Handle submission form by using AJAX
document.getElementById("contactForm").addEventListener("submit", function(event) {
    event.preventDefault();
    
    // It check if user is logged in
    <?php if (!isset($_SESSION['user_id'])): ?>
        modal.style.display = "block";
        return;
    <?php endif; ?>

    const form = this;
    const formData = new FormData(form);

    fetch("contact.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("successMessage").style.display = "block";
        form.reset();
    })
    .catch(error => console.error("Error:", error));
});
</script>

<script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>


