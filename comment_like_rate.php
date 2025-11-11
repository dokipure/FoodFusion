<?php
session_start();
header('Content-Type: application/json');
include 'includes/config.php';


if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    $input = json_decode(file_get_contents('php://input'), true);
} else {
    $input = $_POST;
}

if (!isset($input['action'])) {
    echo json_encode(['success' => false, 'message' => 'No action specified.']);
    exit;
}

$action = $input['action'];
$recipe_id = intval($input['recipe_id'] ?? 0);

// 💬 Handle Like
if ($action === 'like') {
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        echo json_encode(['success' => false, 'message' => 'You must be logged in to like.']);
        exit;
    }

    $check = $conn->prepare("SELECT * FROM likes WHERE recipe_id = ? AND user_id = ?");
    $check->bind_param("ii", $recipe_id, $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'You already liked this.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO likes (recipe_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $recipe_id, $user_id);
    $stmt->execute();

    if ($_POST['action'] === 'like') {
        $recipe_id = $_POST['recipe_id'];
        
        // like count in database
        $stmt = $conn->prepare("UPDATE recipes SET like_count = like_count + 1 WHERE recipe_id = ?");
        $stmt->bind_param("i", $recipe_id);
        
        if ($stmt->execute()) {
            // new like count
            $query = "SELECT like_count FROM recipes WHERE recipe_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $recipe_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            echo json_encode([
                'success' => true,
                'new_like_count' => $row['like_count']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update like count'
            ]);
        }
    }
    $count_query = $conn->prepare("SELECT COUNT(*) AS like_count FROM likes WHERE recipe_id = ?");
    $count_query->bind_param("i", $recipe_id);
    $count_query->execute();
    $count_result = $count_query->get_result()->fetch_assoc();

    echo json_encode(['success' => true, 'new_like_count' => $count_result['like_count']]);
    exit;
}

// 💬 Handle Comment
if ($action === 'comment') {
    $user_id = $_SESSION['user_id'] ?? ($input['user_id'] ?? null);
    $comment = trim($input['comment'] ?? '');

    if (!$user_id) {
        echo json_encode(['success' => false, 'message' => 'You must be logged in to comment.']);
        exit;
    }

    if (empty($comment)) {
        echo json_encode(['success' => false, 'message' => 'Comment cannot be empty.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO comments (recipe_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $recipe_id, $user_id, $comment);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'comment' => [
            'username' => $_SESSION['username'] ?? 'Anonymous',
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s'),
        ]
    ]);
    exit;
}
