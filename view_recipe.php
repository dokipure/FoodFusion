<?php
session_start();
require 'includes\config.php';

if (!isset($_GET['id'])) {
    die("Invalid recipe.");
}

$recipe_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    die("Recipe not found.");
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recipe['title']); ?> - Recipe</title>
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
                <li><a href="recipes.php">Recipe Collection</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="recipe-details">
            <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
            <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" 
           alt="<?php echo htmlspecialchars($recipe['title']); ?>" 
            onerror="if (this.src !== 'images/recipes/default-recipe.jpg') this.src='images/recipes/default-recipe.jpg';">
            <p><?php echo htmlspecialchars($recipe['description']); ?></p>
            <h2>Ingredients</h2>
            <p><?php echo nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>

            <h2>Instructions</h2>
            <p><?php echo nl2br(htmlspecialchars($recipe['instructions'])); ?></p>

            <p><strong>Cuisine:</strong> <?php echo htmlspecialchars($recipe['cuisine_type']); ?></p>
            <p><strong>Dietary Preference:</strong> <?php echo htmlspecialchars($recipe['dietary_preference']); ?></p>
            <p><strong>Difficulty:</strong> <?php echo htmlspecialchars($recipe['difficulty']); ?></p>
        </section>
                           
        <section class="community-section">
        <h2>Community</h2>
        <?php
        // Get both likes from likes table and the recipe's like_count
        $like_count_query = $conn->prepare("SELECT r.like_count, COUNT(l.like_id) as total_likes 
            FROM recipes r 
            LEFT JOIN likes l ON r.recipe_id = l.recipe_id 
            WHERE r.recipe_id = ?
            GROUP BY r.recipe_id, r.like_count");
        $like_count_query->bind_param("i", $recipe_id);
        $like_count_query->execute();
        $like_count_result = $like_count_query->get_result();
        $like_data = $like_count_result->fetch_assoc();
        $like_count = $like_data ? $like_data['total_likes'] : 0;
        ?>
        <div class="likes-section">
 <button id="like-btn-<?php echo $recipe_id; ?>" class="btn btn-outline-danger like-btn" onclick="likeRecipe(<?php echo $recipe_id; ?>)">
    <span class="heart">🤍</span> Like
</button>
    <span id="like-count-<?php echo $recipe_id; ?>" data-like-id="<?php echo $recipe_id; ?>">
        <?php echo $like_count; ?> Likes
    </span>
</div>

        <!-- Comment Form -->
        <form id="comment-form"  onsubmit="addComment(event)">
    <textarea name="comment" id="comment-text" placeholder="Write a comment..." required></textarea>
    <button type="submit" class="btn btn-comment">Post Comment</button>
</form>       

<?php
// Fetch comments for the recipe
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if ($input['action'] === 'comment') {
        $comment = trim($input['comment']);
        $user_id = $_SESSION['user_id'] ?? null; 

        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'You must be logged in to comment.']);
            exit;
        }

        if (empty($comment)) {
            echo json_encode(['success' => false, 'message' => 'Comment cannot be empty.']);
            exit;
        }

        $comment_stmt = $conn->prepare("INSERT INTO comments (recipe_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        $comment_stmt->bind_param("iis", $recipe_id, $user_id, $comment);

        if ($comment_stmt->execute()) {
            echo json_encode([
                'success' => true,
                'comment' => [
                    'username' => $_SESSION['username'], 
                    'comment' => $comment,
                    'created_at' => date('Y-m-d H:i:s'),
                ],
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add comment.']);
        }

        $comment_stmt->close();
        exit;
    } elseif ($input['action'] === 'like') {
        $user_id = $_SESSION['user_id'] ?? null;

        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'You must be logged in to like.']);
            exit;
        }

        $like_check_stmt = $conn->prepare("SELECT * FROM likes WHERE recipe_id = ? AND user_id = ?");
        $like_check_stmt->bind_param("ii", $recipe_id, $user_id);
        $like_check_stmt->execute();
        $like_check_result = $like_check_stmt->get_result();

        if ($like_check_result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'You have already liked this recipe.']);
            exit;
        }

        $like_stmt = $conn->prepare("INSERT INTO likes (recipe_id, user_id) VALUES (?, ?)");
        $like_stmt->bind_param("ii", $recipe_id, $user_id);

        if ($like_stmt->execute()) {
            $new_like_count_query = $conn->prepare("SELECT COUNT(*) AS like_count FROM likes WHERE recipe_id = ?");
            $new_like_count_query->bind_param("i", $recipe_id);
            $new_like_count_query->execute();
            $new_like_count_result = $new_like_count_query->get_result();
            $new_like_count = $new_like_count_result->fetch_assoc()['like_count'];

            echo json_encode(['success' => true, 'new_like_count' => $new_like_count]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to like the recipe.']);
        }

        $like_stmt->close();
        exit;
    }
}
$comment_query = $conn->prepare("SELECT c.comment, u.email, c.created_at FROM comments c JOIN users u ON c.user_id = u.user_id WHERE c.recipe_id = ? ORDER BY c.created_at DESC");
if ($comment_query === false) {
    die("Error preparing query: " . $conn->error);
}

$comment_query->bind_param("i", $recipe_id);
if (!$comment_query->execute()) {
    die("Error executing query: " . $comment_query->error);
}

$comments_result = $comment_query->get_result();
if ($comments_result === false) {
    die("Error fetching comments: " . $conn->error);
}
?>

 <!-- Comments Section -->
<div id="comments-section">
    <?php
    if ($comments_result->num_rows > 0):
        while ($comment = $comments_result->fetch_assoc()): ?>
            <div class="comment">
                <p><strong><?php echo htmlspecialchars($comment['email']); ?>:</strong> <?php echo htmlspecialchars($comment['comment']); ?></p>
                <small><?php echo htmlspecialchars($comment['created_at']); ?></small>
            </div>
        <?php endwhile;
    else: ?>
        <p>No comments yet. Be the first to comment!</p>
    <?php endif; ?>
</div>
    </section>

    <!-- Newsletter Signup Section -->
    <section class="newsletter-section">
        <h2>Join Our Community</h2>
        <p>Sign up for our newsletter to get the latest recipes and updates!</p>
        <form method="POST" action="subscribe_newsletter.php" class="newsletter-form">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" class="btn btn-newsletter">Subscribe</button>
        </form>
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
 function addComment(event) {
    event.preventDefault(); // Prevent form from refreshing page

    const recipeId = <?php echo $recipe_id; ?>;
    const commentText = document.getElementById('comment-text').value;

    if (!commentText.trim()) {
        alert("Comment cannot be empty!");
        return;
    }

    fetch('comment_like_rate.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'comment',
            recipe_id: recipeId,
            comment: commentText,
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
          
            const commentsSection = document.getElementById('comments-section');
            const newComment = `
                <div class="comment">
                    <p><strong>${data.comment.username}:</strong> ${data.comment.comment}</p>
                    <small>${data.comment.created_at}</small>
                </div>
            `;
            commentsSection.innerHTML = newComment + commentsSection.innerHTML;
            document.getElementById('comment-text').value = ''; 
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("An error occurred while adding your comment. Please try again.");
    });
}
</script>

<script>
function likeRecipe(recipeId) {
    fetch('comment_like_rate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'like',
            recipe_id: recipeId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
          
            const likeElement = document.getElementById('like-count-' + recipeId);
            if (likeElement) {
                likeElement.innerText = `${data.new_like_count} Likes`;
            }

            // heart icon
            const likeBtn = document.getElementById('like-btn-' + recipeId);
            const heart = likeBtn.querySelector('.heart');
            heart.textContent = '❤️';
            
            // Store liked state
            localStorage.setItem(`recipe-${recipeId}-liked`, 'true');
            
            // Disable button
            likeBtn.disabled = true;
        } else {
            alert(data.message || 'Error updating like count');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Error processing like. Please try again.");
    });
}

// Check liked state on page load
document.addEventListener('DOMContentLoaded', function() {
    const recipeId = <?php echo $recipe_id; ?>;
    if (localStorage.getItem(`recipe-${recipeId}-liked`) === 'true') {
        const likeBtn = document.getElementById('like-btn-' + recipeId);
        if (likeBtn) {
            const heart = likeBtn.querySelector('.heart');
            heart.textContent = '❤️';
            likeBtn.disabled = true;
        }
    }
});
</script>

    <script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>
