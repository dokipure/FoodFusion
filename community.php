<?php
session_start();


require 'includes/config.php';

// Ensure database connection is established
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Basic login check
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to access the Community Cookbook.";
    header("Location: index.php");
    exit();
}

// Handle Recipe Submission
// Fetch Recipes
$recipes = $conn->query("SELECT r.*, CONCAT(u.first_name, ' ', u.last_name) AS username, r.like_count 
                        FROM recipes r 
                        LEFT JOIN users u ON r.user_id = u.user_id 
                        ORDER BY r.created_at DESC");

if (!$recipes) {
    $_SESSION['error'] = "Error fetching recipes: " . $conn->error;
    header("Location: community.php");
    exit();
}

// Fetch Featured Recipes
$featured_recipes = $conn->query("SELECT * FROM recipes ORDER BY like_count DESC LIMIT 3");
if (!$featured_recipes) {
    die("Error fetching featured recipes: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_recipe'])) {
    // Validate Required Fields
    if (empty($_POST['title']) || empty($_POST['description']) || empty($_POST['ingredients']) || 
        empty($_POST['instructions']) || empty($_POST['cuisine']) || 
        empty($_POST['dietary_preference']) || empty($_POST['difficulty'])) {
        $_SESSION['error'] = "All fields are required";
        header("Location: community.php");
        exit();
    }

    $recipe_title = trim($_POST['title']);
    $recipe_description = trim($_POST['description']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $cuisine = trim($_POST['cuisine']);
    $dietary_preference = trim($_POST['dietary_preference']);
    $difficulty = trim($_POST['difficulty']);
    $user_id = $_SESSION['user_id'];
    $image_path = '';

    // Apply htmlspecialchars after ensuring values are not null
    $recipe_title = htmlspecialchars($recipe_title);
    $recipe_description = htmlspecialchars($recipe_description);
    $ingredients = htmlspecialchars($ingredients);
    $instructions = htmlspecialchars($instructions);
    $cuisine = htmlspecialchars($cuisine);
    $dietary_preference = htmlspecialchars($dietary_preference);
    $difficulty = htmlspecialchars($difficulty);

    // Handle Image Upload
    if (isset($_FILES["uploadfile"]) && $_FILES["uploadfile"]["error"] == 0) {
      
        // Check file size (1.4MB limit)
        $maxFileSize = 1.4 * 1024 * 1024; // 1.4MB in bytes
        if ($_FILES["uploadfile"]["size"] > $maxFileSize) {
            $_SESSION['error'] = "Image size must be less than 1.4MB";
            header("Location: community.php");
            exit();
        }

         // Check for valid image file types
         $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
         $fileType = $_FILES["uploadfile"]["type"];
         if (!in_array($fileType, $allowedTypes)) {
             $_SESSION['error'] = "Only image files (JPG, PNG, GIF) are allowed.";
             header("Location: community.php");
             exit();
         }

        // In the image upload section
        $uploadDir = 'images/recipes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $timestamp = time();
        $random = rand(1000, 9999);
        $original_name = basename($_FILES["uploadfile"]["name"]);
        $image_name = $timestamp . '_' . $random . '_' . $original_name;
        $image_path = $uploadDir . $image_name;
        
        // Store the relative path in the database (this is the key change)
        $image_path = str_replace('\\', '/', $image_path); 
        
      
        if (!move_uploaded_file($_FILES["uploadfile"]["tmp_name"], $image_path)) {
            $_SESSION['error'] = "Failed to upload image.";
            header("Location: community.php");
            exit();
        }
    }

    // Insert Recipe into Database
    $stmt = $conn->prepare("INSERT INTO recipes (user_id, title, description, ingredients, instructions, cuisine_type, dietary_preference, difficulty, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssss", $user_id, $recipe_title, $recipe_description, $ingredients, $instructions, $cuisine, $dietary_preference, $difficulty, $image_path);

// After successful recipe submission
if ($stmt->execute()) {
    $_SESSION['success'] = "Recipe submitted successfully!";
    header("Location: community.php");
    exit();
} else {
    $_SESSION['error'] = "Error submitting recipe: " . $stmt->error;
    header("Location: community.php");
    exit();
}
$stmt->close();
} 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Cookbook - FoodFusion</title>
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
            <li><a href="community.php">Community Cookbook</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<main>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <section class="community-intro">
    <h1 class="community-title">🌟 Community Cookbook 🌟</h1>
    <div class="community-description">
        <p>Welcome to the <strong>FoodFusion Community Cookbook</strong>! Here, you can share your culinary creations with fellow food lovers.</p>
        <p>Join our vibrant community of food enthusiasts and explore a diverse range of recipes from around the world.</p>
        <p>Whether you're a seasoned chef or a beginner in the kitchen, there's something for everyone here.</p>
        <p>From quick weeknight dinners to elaborate feasts, our community is here to inspire and support you on your culinary journey.</p>
        <p>Discover new flavors, learn new techniques, and connect with like-minded individuals who share your passion for cooking.</p>
        <p><strong>Share your favorite recipes, discover new dishes, and connect with fellow food enthusiasts!</strong></p>
    </div>
</section>

    <!-- Recipe Submission Form -->
    <section class="submit-recipe">
        <h2>Submit Your Recipe</h2>
        <form action="community.php" method="POST" enctype="multipart/form-data">
          
            <input type="hidden" name="MAX_FILE_SIZE" value="1468006"/> 
            
            <label for="title">Recipe Title:</label>
            <input type="text" name="title" required>

            <label for="description">Description:</label>
            <textarea name="description" required></textarea>

            <label for="ingredients">Ingredients:</label>
            <textarea name="ingredients" required></textarea>

            <label for="instructions">Instructions:</label>
            <textarea name="instructions" required></textarea>

            <label for="cuisine">Cuisine Type:</label>
            <select id="cuisine" name="cuisine" required>
                <option value="">Select Cuisine Type</option>
                <option value="Italian">Italian</option>
                <option value="Mexican">Mexican</option>
                <option value="Indian">Indian</option>
                <option value="Chinese">Chinese</option>
                <option value="American">American</option>
                <option value="French">French</option>
                <option value="Ghanaian">Ghanaian</option>
                <option value="Nigerian">Nigerian</option>
            </select>

            <label for="dietary_preference">Dietary Preference:</label>
            <select id="dietary" name="dietary_preference" required>
                <option value="Vegetarian">Vegetarian</option>
                <option value="Non-Vegetarian">Non-Vegetarian</option>
                <option value="Pescatarian">Pescatarian</option>
                <option value="Vegan">Vegan</option>
                <option value="Gluten-Free">Gluten-Free</option>
            </select>

            <label for="difficulty">Difficulty:</label>
            <select id="difficult" name="difficulty" required>
                <option value="Easy">Easy</option>
                <option value="Medium">Medium</option>
                <option value="Hard">Hard</option>
            </select>

            <label for="uploadfile">Upload Image:</label>
            <input type="file" name="uploadfile" accept="image/*" required>

            <button type="submit" name="submit_recipe" class="btn btn-primary">Submit Recipe</button>
        </form>
</section>

<!-- Shared Recipes -->
<section class="shared-recipes">
    <h2>Shared Recipes</h2>
    <div class="container">
        <div class="row">
            <?php while ($recipe = $recipes->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
               
                <div class="card">
                    <?php 
                        $imagePath = $recipe['image_path'];

                        $imagePath = str_replace('\\', '/', $imagePath);
                        if (!empty($imagePath) && file_exists($imagePath)) {
                            echo '<img src="' . htmlspecialchars($imagePath) . '" class="card-img-top" alt="Recipe Image" style="height: 200px; object-fit: cover;">';
                        } else {
                            echo '<img src="images/default-recipe.jpg" class="card-img-top" alt="Default Recipe Image" style="height: 200px; object-fit: cover;">';
                        }
                    ?>
                    <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($recipe['description']); ?></p>
                    <p><strong>Submitted by:</strong> <?php echo htmlspecialchars($recipe['username']); ?></p>
                    <a href="view_recipe.php?id=<?php echo $recipe['recipe_id']; ?>" class="btn btn-primary mb-2">View Recipe</a>
                    <div class="likes-section">
                    <button id="like-btn-<?php echo $recipe['recipe_id']; ?>" class="btn btn-outline-danger like-btn" onclick="likeRecipe(<?php echo $recipe['recipe_id']; ?>)">
                      <span class="heart">🤍</span> Like
                    </button>
                    <span id="like-count-<?php echo $recipe['recipe_id']; ?>" data-like-id="<?php echo $recipe['recipe_id']; ?>">
                    <?php echo $recipe['like_count']; ?> Likes</span>
                    </div>
                    <div class="comment-section mt-3">
                    <textarea id="comment-text-<?php echo $recipe['recipe_id']; ?>" class="form-control" placeholder="Leave a comment..."></textarea>
                    <button class="btn btn-outline-secondary mt-2" onclick="postComment(<?php echo $recipe['recipe_id']; ?>, <?php echo $_SESSION['user_id']; ?>)">Post Comment</button>
                    </div>
                </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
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

<script>
function postComment(recipeId, userId) {
    const commentText = document.getElementById('comment-text-' + recipeId).value;

    fetch('comment_like_rate.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=comment&recipe_id=' + recipeId + '&user_id=' + userId + '&comment=' + encodeURIComponent(commentText)
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === 'success') {
            alert('Comment posted!');
            location.reload(); 
        }

        if (!commentText.trim()) {
    alert("Comment can't be empty!");
    return;
}

    });
}

</script>


<script>
function likeRecipe(recipeId) {
    fetch('comment_like_rate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=like&recipe_id=' + recipeId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
          
            const likeCountElements = document.querySelectorAll(`[data-like-id='${recipeId}']`);
            likeCountElements.forEach(element => {
                element.textContent = `${data.new_like_count} Likes`;
            });

            // heart icon and button state
            const likeBtn = document.getElementById('like-btn-' + recipeId);
            if (likeBtn) {
                const heart = likeBtn.querySelector('.heart');
                heart.textContent = '❤️';

                // Store the liked state
                localStorage.setItem(`recipe-${recipeId}-liked`, 'true');
                likeBtn.disabled = true;
            }
        } else {
            alert(data.message || 'Error updating like count');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Error processing like. Please try again.");
    });
}


document.addEventListener('DOMContentLoaded', function() {
    // like buttons
    const likeButtons = document.querySelectorAll('.like-btn');
    likeButtons.forEach(button => {
        const recipeId = button.id.split('-')[2];
        if (localStorage.getItem(`recipe-${recipeId}-liked`) === 'true') {
            const heart = button.querySelector('.heart');
            if (heart) {
                heart.textContent = '❤️';
            }
            button.disabled = true;
        }
    });
});
</script>

<script src="brp/js/bootstrap.bundle.min.js"></script>
</body>