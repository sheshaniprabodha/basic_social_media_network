<?php
// Include database connection file
include('db_connection.php');

// Check if user ID is provided
if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Prepare SQL query to fetch profile information
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    
    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if user exists
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        
        // Return user data as JSON
        echo json_encode($user_data);
    } else {
        // User not found
        echo json_encode(['error' => 'User not found']);
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // No user_id parameter provided
    echo json_encode(['error' => 'No user ID provided']);
}
?>
