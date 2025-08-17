<?php
// update_profile.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'You must be logged in to update your profile.']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $username = trim($_POST['username']);
    $profilePicture = $_FILES['profilePicture'];

    // Validate input
    if (empty($username)) {
        echo json_encode(['success' => false, 'message' => 'Username cannot be empty.']);
        exit;
    }

    // Handle profile picture upload
    $uploadDirectory = '../uploads/profile_pics/';
    $filePath = null;

    if (!empty($profilePicture['name'])) {
        $fileName = basename($profilePicture['name']);
        $filePath = $uploadDirectory . uniqid() . "_" . $fileName;
        $fileType = pathinfo($filePath, PATHINFO_EXTENSION);

        // Validate file type
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($fileType), $allowedTypes)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type for profile picture.']);
            exit;
        }

        // Move uploaded file
        if (!move_uploaded_file($profilePicture['tmp_name'], $filePath)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload profile picture.']);
            exit;
        }
    }

    // Update user profile in database
    $query = $conn->prepare('UPDATE users SET username = ?, profile_picture = IFNULL(?, profile_picture) WHERE id = ?');
    $query->bind_param('ssi', $username, $filePath, $userId);

    if ($query->execute()) {
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update profile. Please try again.']);
    }

    $query->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

$conn->close();
?>
