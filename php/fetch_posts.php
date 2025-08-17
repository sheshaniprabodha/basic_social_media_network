<?php
// fetch_posts.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login to the system to view posts.']);
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch posts for the logged-in user
$query = $conn->prepare('SELECT content, timestamp FROM posts WHERE user_id = ? ORDER BY timestamp DESC');
$query->bind_param('i', $userId);
$query->execute();
$result = $query->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = [
        'content' => $row['content'],
        'timestamp' => $row['timestamp'],
    ];
}

// Ensure the response always includes a success key
echo json_encode(['success' => true, 'posts' => $posts]);

$query->close();
$conn->close();
?>
