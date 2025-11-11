<?php
session_start(); // Start a session for user tracking if needed
require 'includes/config.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Resources - FoodFusion</title>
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
                <li><a href="educational.php">Educational Resources</a></li>
            </ul>
            <button id="joinUsBtn">Join Us</button>
        </nav>
    </header>

    <main class="culinary-resources">
        <h1>🌟 Your Culinary Guide to Flavorful Adventures! 🌟</h1>
        <p><strong>Discover a treasure trove of expert-curated recipes, cooking guides, and tutorial videos designed to elevate your culinary skills! Whether you're mastering the art of baking, diving into international flavors, or perfecting classic dishes, this is your go-to hub for everything delicious.</strong></p>
        <p><strong>🔥 Browse, Download, and Cook with Confidence! 🔥</strong></p>
        
        <!-- Recipe Cards Section -->
        <section class="resource-section">
            <h2>Recipe Cards</h2>
            <div class="recipe-card-grid">
                <div class="resource-card">
                    <div class="card-preview">
                        <img src="images/download/sweet_trests_collections_preview.jpg" alt="Dessert Recipes">
                        <span class="file-type">PDF</span>
                    </div>
                    <div class="card-content">
                        <h3>Sweet Treats Collection</h3>
                        <p>Delicious dessert recipes for every occasion</p>
                        <div class="card-meta">
                            <span>📄 2 Page</span>
                        </div>
                        <a href="images/download/🍰 Sweet Treats Collection.pdf" class="download-btn" target="_blank">
                            Download Recipe
                            <span class="download-icon">↓</span>
                        </a>
                    </div>
                </div>

                <div class="resource-card">
                    <div class="card-preview">
                    <img src="images/download/Ghanaian_Recipes_preview.png" alt="Preview of Jollof Rice PDF">
                    <span class="file-type">PDF</span>
                </div>
                    <div class="card-content">
                        <h3>Ghanaian Recipes</h3>
                        <p>Explore the rich flavors of Ghanaian cuisine</p>
                        <div class="card-meta">
                            <span>📄 2 Pages</span>
                        </div>
                        <a href="images/download/🇬🇭 Ghanaian Recipes.pdf" class="download-btn" target="_blank">
                        Download Recipes
                            <span class="download-icon">↓</span>
                        </a>
                    </div>
                </div>

                <div class="resource-card">
                    <div class="card-preview">
                        <img src="images/download/Nigeria_Recipes_preview.jpg" alt="Nigerian Recipes">
                        <span class="file-type">PDF</span>
                    </div>
                    <div class="card-content">
                        <h3>Nigerian Recipes</h3>
                        <p>Authentic Nigerian recipes with cultural insights</p>
                        <div class="card-meta">
                            <span>📄 2 Page</span>
                        </div>
                        <a href="images/download/🇳🇬 Nigerian Recipes.pdf" class="download-btn" target="_blank">
                            Download Recipes
                            <span class="download-icon">↓</span>
                        </a>
                    </div>
                </div>
            </div>
</section> 

        <!-- Cooking Tips Section -->
        <section class="resource-section">
            <h2>Cooking Tips & Techniques</h2>
            <div class="tips-grid">
                <div class="tip-card">
                    <div class="tip-icon">🔪</div>
                    <h3>Knife Skills</h3>
                    <ul class="tip-list">
                        <li>Basic cutting techniques</li>
                        <li>Knife maintenance</li>
                        <li>Safety guidelines</li>
                    </ul>
                    <a href="images/download/knife_hacks.mp4" class="tip-download" download>
                        Download Guide
                    </a>
                </div>

                <div class="tip-card">
                    <div class="tip-icon">🍝</div>
                    <h3>Pasta Making</h3>
                    <ul class="tip-list">
                        <li>Fresh pasta basics</li>
                        <li>Dough techniques</li>
                        <li>Shaping methods</li>
                    </ul>
                    <a href="images/download/Pasta_making.mp4" class="tip-download" download>
                        Download Guide
                    </a>
                </div>
            </div>
        </section>
       

        <!-- Video Section -->
        <section class="resource-section">
            <h2>Instructional Videos</h2>
            <div class="video-grid">
                <div class="video-card">
                    <div class="video-wrapper">
                        <iframe src="images/download/Cooking_tech.mp4" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    </div>
                    <div class="video-info">
                        <h3>Basic Cooking Techniques</h3>
                        <p>Master the fundamentals of cooking with our comprehensive guide</p>
                    </div>
                </div>
            </div>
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
    document.querySelectorAll('.rating-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const recipeId = formData.get('recipe_id');
        const rating = formData.get('rating');

        fetch('add_rating.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                
                const avgRatingElement = document.querySelector(`#avg-rating-${recipeId}`);
                avgRatingElement.textContent = `⭐ ${data.avg_rating}`;
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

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