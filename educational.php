<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educational Resources - FoodFusion</title>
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
            </ul>
            <button id="joinUsBtn">Join Us</button>
            </nav>
    </header>
       

    <main>
    <main class="educational-resources">
    <h1>Educational Resources</h1>
    <p class="intro-text"><strong>Explore our comprehensive collection of resources on renewable energy, sustainable cooking, energy efficiency, and eco-friendly practices.</strong></p>

    <!-- Search and Filter Section -->
    <div class="resource-filter">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search resources...">
            <span class="search-icon">🔍</span>
        </div>
        <select id="categoryFilter">
            <option value="all">All Categories</option>
            <option value="energy">Energy</option>
            <option value="cooking">Cooking</option>
            <option value="waste">Waste Management</option>
            <option value="seasonal">Seasonal Guides</option>
        </select>
    </div>

    <section class="resource-section">
        <h2>📄 Downloadable Resources</h2>
        <div class="resource-grid">
            <div class="resource-card">
                <div class="resource-icon">📘</div>
                <h3>Sustainable Cooking Practices</h3>
                <p>Discover eco-friendly cooking methods and tips.</p>
                <a href="images/download/🌱 Sustainable Cooking Practices.pdf" class="download-btn" target="_blank">
                    Download PDF
                    <span class="download-icon">↓</span>
                </a>
            </div>
            <div class="resource-card">
                <div class="resource-icon">📙</div>
                <h3>Energy Conservation Guide</h3>
                <p>Tips and tricks for reducing energy consumption in the kitchen.</p>
                <a href="images/download/⚡ Enrgy Conservation Guide.pdf" class="download-btn" target="_blank">
                    Download PDF
                    <span class="download-icon">↓</span>
                </a>
            </div>
            <div class="resource-card">
                <div class="resource-icon">📑</div>
                <h3>Kitchen Equipment Guide</h3>
                <p>Energy-efficient kitchen equipment selection guide.</p>
                <a href="images/download/🧰 Kitchen Equipment Guide.pdf" class="download-btn" target="_blank">
                Download PDF
                <span class="download-icon">↓</span>
                </a>
            </div>
        </div>
    </section>


     <!-- out 
    <section class="resource-section">
        <h2>📊 Infographics</h2>
        <div class="infographic-grid">
            <div class="infographic-card">
                <img src="infographics/food_waste_statistics.png" alt="Food Waste Statistics">
                <h3>Food Waste Statistics</h3>
                <a href="images/download/food_waste.mp4" class="download-btn" download>
                    Download Image
                    <span class="download-icon">↓</span>
                </a>
            </div>
            
            <div class="infographic-card">
                <img src="infographics/seasonal_produce.png" alt="Seasonal Produce Guide">
                <h3>Seasonal Produce Guide</h3>
                <a href="images\download\seasonal-produce.mp4" class="download-btn" download>
                    Download Image
                    <span class="download-icon">↓</span>
                </a>
            </div>
            <div class="infographic-card">
                <img src="infographics/carbon_footprint.png" alt="Kitchen Carbon Footprint">
                <h3>Kitchen Carbon Footprint</h3>
                <a href="infographics/carbon_footprint.png" class="download-btn" download>
                    Download Image
                    <span class="download-icon">↓</span>
                </a>
            </div>
        </div>
    </section>
-->


    <section class="resource-section">
        <h2>🎥 Educational Videos</h2>
        <div class="video-grid">
            <div class="video-card">
                <div class="video-thumbnail">
                    <img src="images/download/waste_food (1).png" alt="Waste Reduction Video">
                    <a href="images/download/food_waste.mp4" class="play-button">▶</a>
                </div>
                <h3>Kitchen Waste Reduction</h3>
                <p>Learn effective strategies to minimize kitchen waste.</p>
            </div>
            <div class="video-card">
                <div class="video-thumbnail">
                    <img src="images/download/seasonal_tip.png" alt="Seasonal Cooking">
                    <a href="images/download/seasonal_guide.mp4" class="play-button">▶</a>
                </div>
                <h3>Seasonal Cooking Guide</h3>
                <p>How to make the most of seasonal ingredients.</p>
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
    document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const resourceCards = document.querySelectorAll('.resource-card, .infographic-card, .video-card');

    function filterResources() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;

        resourceCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const description = card.querySelector('p')?.textContent.toLowerCase() || '';
            const category = card.dataset.category || 'all';

            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            const matchesCategory = selectedCategory === 'all' || category === selectedCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = '';
                card.style.animation = 'fadeIn 0.6s ease-out forwards';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // event listeners
    searchInput.addEventListener('input', filterResources);
    categoryFilter.addEventListener('change', filterResources);

    // loading animation
    resourceCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// lazy loading for images
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
});
</script>
    <script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>
