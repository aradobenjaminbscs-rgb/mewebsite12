<?php
// Start the session to access session variables.
session_start();

// Set the response header to JSON.
header('Content-Type: application/json');

// Use a URL parameter to determine the requested action.
// e.g., /api.php?action=check_auth or /api.php?action=logout
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'check_auth':
        // Check if the user is logged in by looking for the session variable.
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
            // User is authenticated.
            echo json_encode([
                'status' => 'authorized',
                'fullName' => $_SESSION['fullName'] ?? 'User' // Provide a fallback name
            ]);
        } else {
            // User is not authenticated.
            echo json_encode(['status' => 'unauthorized']);
        }
        break;

    case 'logout':
        // Unset all session variables.
        $_SESSION = [];

        // Destroy the session completely.
        session_destroy();

        // Send confirmation to the client.
        echo json_encode(['status' => 'logged_out']);
        break;

    default:
        // Handle invalid or missing actions.
        http_response_code(400); // Bad Request
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid API action specified.'
        ]);
        break;
}

?>
