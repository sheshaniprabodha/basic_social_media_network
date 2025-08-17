<?php
// create_post.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'You must be logged in to create a post.']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $postContent = trim($_POST['postContent']);

    // Validate input
    if (empty($postContent)) {
        echo json_encode(['success' => false, 'message' => 'Post content cannot be empty.']);
        exit;
    }

    // Insert post into database
    $query = $conn->prepare('INSERT INTO posts (user_id, content, timestamp) VALUES (?, ?, NOW())');
    $query->bind_param('is', $userId, $postContent);

    if ($query->execute()) {
        echo json_encode(['success' => true, 'message' => 'Post created successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create post. Please try again.']);
    }

    $query->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>
