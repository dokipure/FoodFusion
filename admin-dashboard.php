<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("❌ Access Denied! Only admins can access this page.");
}

require 'includes/config.php';


// Handle user deletion
if (isset($_POST['delete_user'])) {
    $user_id = (int)$_POST['user_id'];
    
    // First, delete all recipes associated with the user
    $delete_recipes = $conn->prepare("DELETE FROM recipes WHERE user_id = ?");
    $delete_recipes->bind_param("i", $user_id);
    $delete_recipes->execute();
    
    // delete the user
    $delete_user = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $delete_user->bind_param("i", $user_id);
    
    if ($delete_user->execute()) {
        $success_message = "User and their recipes have been deleted successfully.";
    } else {
        $error_message = "Error deleting user: " . $conn->error;
    }
    
    $delete_user->close();
    $delete_recipes->close();
}

// Fetch all recipes
$recipes_stmt = $conn->prepare("SELECT recipe_id, title, submitted_by FROM recipes");
$recipes_stmt->execute();
$recipes_result = $recipes_stmt->get_result();

// Fetch all users with their recipe counts
$users_stmt = $conn->prepare("
    SELECT u.*, COUNT(r.recipe_id) as recipe_count 
    FROM users u 
    LEFT JOIN recipes r ON u.user_id = r.user_id 
    GROUP BY u.user_id
");
$users_stmt->execute();
$users_result = $users_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoodFusion</title>
    <link rel="stylesheet" href="brp/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats-number {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b6b;
        }
    </style>
</head>
<body>

<header>
    <nav class="sidebar">
        <h2 class="logo">FoodFusion Admin</h2>
        <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="recipes.php">📜 Recipe Collection</a></li>
            <li><a href="logout.php" class="logout-btn">🚪 Logout</a></li>
        </ul>
    </nav>
</header>

<!-- Main Content -->
<div class="main-content">
    <h1>Welcome, <span class="badge bg-primary">Admin</span></h1>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h3>Total Users</h3>
                <div class="stats-number"><?php echo $users_result->num_rows; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <h3>Total Recipes</h3>
                <div class="stats-number"><?php echo $recipes_result->num_rows; ?></div>
            </div>
        </div>
    </div>

    <!-- Users Section -->
    <section class="content dashboard-card">
        <h2>👥 Manage Users</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Recipes</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['user_id']) ?></td>
                            <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td><?= $user['recipe_count'] ?></td>
                            <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user and all their recipes?');">
                                    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                    <button type="submit" name="delete_user" class="btn btn-sm btn-danger">🗑️ Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Recipes Section -->
    <section class="content dashboard-card">
        <h2>📌 All Recipes</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recipes_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['recipe_id']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['submitted_by']) ?></td>
                            <td>
                                <a href="edit-recipe.php?id=<?= urlencode($row['recipe_id']) ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="delete-recipe.php?id=<?= urlencode($row['recipe_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this recipe?')">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script src="brp/js/bootstrap.bundle.min.js"></script>
</body>
</html>