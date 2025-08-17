<?php
// like_post.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'You must be logged in to like a post.']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $postId = intval($_POST['postId']);

    // Validate input
    if (empty($postId)) {
        echo json_encode(['success' => false, 'message' => 'Invalid post ID.']);
        exit;
    }

    // Check if user has already liked the post
    $checkQuery = $conn->prepare('SELECT * FROM likes WHERE user_id = ? AND post_id = ?');
    $checkQuery->bind_param('ii', $userId, $postId);
    $checkQuery->execute();
    $result = $checkQuery->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'You have already liked this post.']);
        exit;
    }

    // Insert like into database
    $likeQuery = $conn->prepare('INSERT INTO likes (user_id, post_id) VALUES (?, ?)');
    $likeQuery->bind_param('ii', $userId, $postId);

    if ($likeQuery->execute()) {
        echo json_encode(['success' => true, 'message' => 'Post liked successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to like the post. Please try again.']);
    }

    $likeQuery->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>
