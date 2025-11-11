<?php
session_start(); // Start the session

require 'includes/config.php'; // Include your database connection

// To test the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// To fetch featured recipes from the database
$result = $conn->query("SELECT recipe_id, title, description, image_path FROM recipes LIMIT 3");

// Check if the query was successful
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - FoodFusion</title>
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
                <li><a href="recipes.php">Recipe Collection</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="resources.php">Culinary Resources</a></li>
                <li><a href="educational.php">Educational Resources</a></li>
            </ul>
            <button id="joinUsBtn">Join Us</button>
        </nav>
    </header>

    <main>
        <section class="about-us">
            <h1>About Us</h1>
            <p>Welcome to FoodFusion, where culinary creativity meets community! Our platform is dedicated to bringing together food enthusiasts, home cooks, and professional chefs to share their passion for cooking.</p>
            
            <h2>Our Culinary Philosophy</h2>
            <p>At FoodFusion, we believe that cooking is an art form that should be accessible to everyone. Our culinary philosophy is rooted in the idea that food brings people together, and we strive to create a space where individuals can explore new flavors, techniques, and cuisines. We encourage experimentation and creativity in the kitchen, allowing each cook to express their unique style.</p>

            <h2>Our Values</h2>
            <ul class="values-list">
                <li>
                    <strong>Community:</strong> We foster a supportive environment where everyone can share their culinary creations and learn from one another.
                </li>
                <li>
                    <strong>Creativity:</strong> We celebrate innovation in cooking and encourage our users to think outside the box.
                </li>
                <li>
                    <strong>Quality:</strong> We prioritize high-quality recipes and resources to ensure that our users have the best cooking experience.
                </li>
                <li>
                    <strong>Inclusivity:</strong> We welcome cooks of all skill levels and backgrounds, promoting diversity in the culinary world.
                </li>
            </ul>

            <h2>Meet Our Team</h2>
            <p>Our team is a diverse group of passionate food lovers, experienced chefs, and culinary educators dedicated to sharing their knowledge and expertise. Together, we work to create a platform that inspires and empowers cooks everywhere.</p>
            <div class="team-group">
                <img src="images\food_fusion_team.png" alt="FoodFusion Team" class="team-image">
                <p>We believe in collaboration and the power of community in the kitchen. Our team is here to support you on your culinary journey!</p>
            </div>

            <h2>Join Our Community</h2>
            <p>Ready to explore new recipes and share your culinary creations? <a href="community.php">Join us today!</a></p>
        </section>
    </main>
          
    <div id="joinUsModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Login</h2>
            <div id="loginForm">
                <form action="login.php" method="POST">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Login</button>
                </form>
                <p>Don't have an account? <a href="#" id="showSignUp">Sign up here</a>.</p>
            </div>
            <div id="signUpForm" style="display: none;">
                <form action="register.php" method="POST">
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

// Sign Up form
showSignUp.onclick = function(event) {
    event.preventDefault();
    loginForm.style.display = "none";
    signUpForm.style.display = "block";
    modalTitle.innerText = "Sign Up";
};

// Login form
showLogin.onclick = function(event) {
    event.preventDefault();
    signUpForm.style.display = "none";
    loginForm.style.display = "block";
    modalTitle.innerText = "Login";
};
</script>

   
    <script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>