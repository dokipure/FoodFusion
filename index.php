<?php
session_start();
require 'includes/config.php'; // To ensure database connection


// To test the database connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// To fetch featured recipes from the database
$result = $conn->query("SELECT recipe_id, title, description, image_path FROM recipes LIMIT 3");


// To check if the query was successful
if (!$result) {
    die("❌ Query failed: " . $conn->error);
}

// Sample culinary trends data 
$culinary_trends = [
    [
        'title' => 'A Plant-Based Eating',
        'description' => 'A growing trend focusing on plant-based ingredients and meals.',
        'image' => 'images/Plant_based.png' 
    ],
    [
        'title' => 'Fermentation',
        'description' => 'The art of fermentation is making a comeback, with foods like kimchi and kombucha gaining popularity.',
        'image' => 'images/Fementation.png' 
    ],
    [
        'title' => 'Sustainable Cooking',
        'description' => 'Sustainability in cooking is becoming essential, with a focus on local and seasonal ingredients.',
        'image' => 'images/sustainbility_in_cooking.png' 
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion - Home</title>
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
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success_message'];
                    unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        
        <!-- main content -->

        <section class="welcome-section">
            <h2>Welcome to FoodFusion</h2>
            <p>Your hub for culinary creativity and home cooking.</p>
            <p>At FoodFusion, we believe in the power of food to bring people together. Join us in exploring new recipes, sharing culinary tips, and celebrating the joy of cooking!</p>
        </section>

        <section class="featured-recipes">
            <h2> Featured Recipes</h2>
            <div class="recipe-list">
                <?php if ($result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="recipe-item">

    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" 
             alt="<?php echo htmlspecialchars($row['title']); ?>"                
             onerror="this.src='images/recipes/default-recipe.jpg'">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
        <a href="recipes.php?id=<?php echo $row['recipe_id']; ?>" class="btn btn-primary">View Recipe</a>
    </div>
    <?php endwhile; ?>
                <?php else: ?>
                    <p>No featured recipes available at this time.</p>
                <?php endif; ?>
                
                <div class="add-recipe-link">
                    <h3>Want to share your own recipe?</h3>
                    <a href="community.php" class="btn btn-success">Add Your Recipe</a>
                </div>
            </div>
        </section>

        <section class="culinary-trends">
            <h2>🌟 Culinary Trends</h2>
            <div class="trend-list">
                <?php foreach ($culinary_trends as $trend): ?>
                    <div class="trend-item">
                        <img src="<?php echo htmlspecialchars($trend['image']); ?>" alt="<?php echo htmlspecialchars($trend['title']); ?>">
                        <h3><?php echo htmlspecialchars($trend['title']); ?></h3>
                        <p><?php echo htmlspecialchars($trend['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="events-carousel">
            <h2>📅 Upcoming Cooking Events</h2>
            <div class="carousel-container">
                <button id="prev-btn">⬅ Prev</button>
                <div class="carousel">
            <div class="event-item active">
                    <img src="images/Italian_cooking_shop.png" alt="Italian Cooking Workshop">
                    <h3>Italian Cooking Workshop</h3>
                        <p>Date: 2024-05-15</p>
                        <p>Location: Cooking Studio A</p>
                    </div>
                    <div class="event-item">
                    <img src="images/Asian_Fusion_Class_cooking_event.png" alt="Italian Cooking Workshop"> 
                    <h3>Asian Fusion Class</h3>
                        <p>Date: 2024-05-25</p>
                        <p>Location: Cooking Studio B</p>
                    </div>
                    <div class="event-item">
                    <img src="images/Dessert_masterclass.png" alt="Italian Cooking Workshop"> 
                        <h3>Dessert Masterclass</h3>
                        <p>Date: 2024-06-05</p>
                        <p>Location: Cooking Studio C</p>
                    </div>
                </div>
                <button id="next-btn">Next ➡</button>
            </div>
        </section>
    </main>

    <!-- Join Us Modal -->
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

    <!-- Cookie Consent Banner -->
    <div id="cookieConsent" class="cookie-consent">
        <p>This website uses cookies to ensure you get the best experience. 
            <a href="cookie.php">Learn more</a>
        </p>
        <button id="acceptCookies">Accept</button>
    </div>

    <footer>
        <p>&copy; 2025 FoodFusion. All rights reserved.</p>
        <a href="privacy.php">Privacy Policy</a> | <a href="cookie.php">Cookie Policy</a>
        <div class="social-media">
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook fa-2x"></i></a>
            <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter fa-2x"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram fa-2x"></i></a>
        </div>
    </footer>

    <script src="brp/js/bootstrap.bundle.min.js"></script>
   
    <script>
        // Cookie Consent
        document.addEventListener("DOMContentLoaded", function() {
            const cookieConsent = document.getElementById("cookieConsent");
            const acceptCookiesButton = document.getElementById("acceptCookies");

            // Force display block if no cookie is set
            if (!document.cookie.includes('cookiesAccepted=true')) {
                setTimeout(() => {
                    cookieConsent.style.display = "block";
                }, 1000); // Show after 1 second
            }

            acceptCookiesButton.addEventListener("click", function() {
                document.cookie = "cookiesAccepted=true;max-age=" + (365 * 24 * 60 * 60) + ";path=/";
                cookieConsent.style.display = "none";
            });
        });

        // Modal functionality
        var modal = document.getElementById("joinUsModal");
        var btn = document.getElementById("joinUsBtn");
        var closeBtn = document.querySelector(".close");
        var showSignUp = document.getElementById("showSignUp");
        var showLogin = document.getElementById("showLogin");
        var loginForm = document.getElementById("loginForm");
        var signUpForm = document.getElementById("signUpForm");
        var modalTitle = document.getElementById("modalTitle");

        btn.onclick = function() {
            modal.style.display = "block";
        };

        closeBtn.onclick = function() {
            modal.style.display = "none";
        };

        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };

        showSignUp.onclick = function(event) {
            event.preventDefault();
            loginForm.style.display = "none";
            signUpForm.style.display = "block";
            modalTitle.innerText = "Sign Up";
        };

        showLogin.onclick = function(event) {
            event.preventDefault();
            signUpForm.style.display = "none";
            loginForm.style.display = "block";
            modalTitle.innerText = "Login";
        };

        // Carousel functionality with auto-rotation
        document.addEventListener("DOMContentLoaded", function() {
            const carousel = document.querySelector(".carousel");
            const items = carousel.querySelectorAll(".event-item");
            const prevBtn = document.getElementById("prev-btn");
            const nextBtn = document.getElementById("next-btn");
            let currentIndex = 0;
            let autoRotateInterval;

            function showItem(index) {
                items.forEach(item => {
                    item.style.display = "none";
                    item.classList.remove("active");
                });
                items[index].style.display = "block";
                items[index].classList.add("active");
            }

            function nextSlide() {
                currentIndex = (currentIndex + 1) % items.length;
                showItem(currentIndex);
            }

            function prevSlide() {
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                showItem(currentIndex);
            }

            function startAutoRotate() {
                autoRotateInterval = setInterval(nextSlide, 5000);
            }

            function stopAutoRotate() {
                clearInterval(autoRotateInterval);
            }

            prevBtn.addEventListener("click", function() {
                prevSlide();
                stopAutoRotate();
                startAutoRotate();
            });

            nextBtn.addEventListener("click", function() {
                nextSlide();
                stopAutoRotate();
                startAutoRotate();
            });

            // Initialize carousel
            showItem(currentIndex);
            startAutoRotate();

            // Pause auto-rotation when hovering over carousel
            carousel.addEventListener("mouseenter", stopAutoRotate);
            carousel.addEventListener("mouseleave", startAutoRotate);
        });
        </script> 
</body>
</html>