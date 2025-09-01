<?php
// Start a session to store login state.
// This should be at the very top of your PHP files.
session_start();

// Set the response header to indicate JSON content.
header('Content-Type: application/json');

/**
 * Simulates a database of users.
 * In a real application, you would connect to a database (e.g., MySQL, PostgreSQL)
 * and query it to find the user. Passwords should be hashed using
 * password_hash() and verified with password_verify().
 */
$users = [
    'admin' => [
        'password' => 'password123', // In production, this should be a hash.
        'fullName' => 'Admin User'
    ],
    'user' => [
        'password' => 'testpass',
        'fullName' => 'Regular User'
    ]
];

// Get the raw POST data from the fetch request.
$jsonData = file_get_contents('php://input');
// Decode the JSON data into a PHP associative array.
$data = json_decode($jsonData, true);

// Check if username and password were provided.
if (isset($data['username']) && isset($data['password'])) {
    $username = $data['username'];
    $password = $data['password'];

    // Check if the user exists and the password is correct.
    if (array_key_exists($username, $users) && $users[$username]['password'] === $password) {
        // --- Login Successful ---
        // Store user information in the session.
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['fullName'] = $users[$username]['fullName'];

        // Send a success response back to the client.
        echo json_encode([
            'status' => 'success',
            'fullName' => $users[$username]['fullName']
        ]);
    } else {
        // --- Login Failed ---
        // Send an error response.
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid username or password.'
        ]);
    }
} else {
    // --- Invalid Input ---
    // Send an error if data is missing.
    http_response_code(400); // Bad Request
    echo json_encode([
        'status' => 'error',
        'message' => 'Username and password are required.'
    ]);
}

?>