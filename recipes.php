<?php
session_start();
require 'includes/config.php';

// Initialize filters
$cuisine_filter = isset($_GET['cuisine']) ? $_GET['cuisine'] : '';
$dietary_filter = isset($_GET['dietary']) ? $_GET['dietary'] : '';
$difficulty_filter = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';

// Build the base query
$query = "SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) AS submitted_by 
          FROM recipes r 
          LEFT JOIN users u ON r.user_id = u.user_id 
          WHERE 1=1";

if (!empty($cuisine_filter)) {
    $query .= " AND cuisine_type = '" . $conn->real_escape_string($cuisine_filter) . "'";
}
if (!empty($dietary_filter)) {
    $query .= " AND dietary_preference = '" . $conn->real_escape_string($dietary_filter) . "'";
}
if (!empty($difficulty_filter)) {
    $query .= " AND difficulty = '" . $conn->real_escape_string($difficulty_filter) . "'";
}

// Execute the query
$result = $conn->query($query);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . $conn->error);
}

if (!$result) {
    die("❌ Query failed: " . $conn->error);
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Collection - FoodFusion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="brp/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="brp/css/recipes.css"> 
</head>
<body>
    <header>
        <nav>
            <div class="logo">FoodFusion</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="resources.php">Culinary Resources</a></li>
                <li><a href="educational.php">Educational Resources</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="recipe-collection">
            <h1>Recipe Collection</h1>
            <p><strong>Explore our curated collection of diverse recipes from around the world, categorized by cuisine type, dietary preferences, and cooking difficulty.</strong></p>
            <div class="filter-options">
    <form method="GET" action="recipes.php" class="filter-form">
        <div class="filter-group">
            <label for="cuisine">Cuisine:</label>
            <select name="cuisine" id="cuisine">
                <option value="">All</option>
                <option value="Italian">Italian</option>
                <option value="Mexican">Mexican</option>
                <option value="Indian">Indian</option>
                <option value="Chinese">Chinese</option>
                <option value="French">French</option>
                <option value="American">American</option>
                <option value="Ghanaian">Ghanaian</option>
                <option value="Nigerian">Nigerian</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="dietary">Dietary:</label>
            <select name="dietary" id="dietary">
                <option value="">All</option>
                <option value="Vegetarian">Vegetarian</option>
                <option value="Non-Vegetarian">Non-Vegetarian</option>
                <option value="Vegan">Vegan</option>
                <option value="Gluten-Free">Gluten-Free</option>
                <option value="Dairy-Free">Dairy-Free</option>
                <option value="Keto">Keto</option>
                <option value="Paleo">Paleo</option>
                <option value="Low-Carb">Low-Carb</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="difficulty">Difficulty:</label>
            <select name="difficulty" id="difficulty">
                <option value="">All</option>
                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>
            </select>
        </div>

        <button type="submit" class="filter-btn">Filter</button>
    </form>
</div> 
<div class="recipe-list">
    <?php
    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()): ?>
            <div class="recipe-item">
                <?php
                     $image_path = htmlspecialchars($row['image_path']);
                     $full_server_path = __DIR__ . '/' . $image_path;
                     
                     // Fallback to default if the file is missing
                     $display_image = (file_exists($full_server_path)) ? $image_path : 'images/default-recipe.jpg';
                     ?>
                     <img src="<?php echo $display_image; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="recipe-image">    

                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="recipe-meta">
                    <span class="cuisine"><?php echo htmlspecialchars($row['cuisine_type']); ?></span> |
                    <span class="difficulty"><?php echo htmlspecialchars($row['difficulty']); ?></span>
                </p>
                <p class="submitted-by">By: <?php echo htmlspecialchars($row['submitted_by']); ?></p>
                <a href="view_recipe.php?id=<?php echo $row['recipe_id']; ?>" class="btn">View Recipe</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No recipes found matching your criteria.</p>
    <?php endif; ?>
</div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 FoodFusion. All rights reserved.</p>
        <a href="privacy.php">Privacy Policy</a> | <a href="cookies.php">Cookie Policy</a>
        <div class="social-media">
    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook fa-2x"></i></a>
    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter fa-2x"></i></a>
    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram fa-2x"></i></a>
</div>
    </footer>


    <script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>