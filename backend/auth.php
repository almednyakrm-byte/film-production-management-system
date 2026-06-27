<?php
// Start the session to handle user authentication
session_start();

// Import the database connection
require_once 'db.php';

// Define a function to check user session status
function checkSessionStatus() {
    // Check if the user is logged in
    if (isset($_SESSION['username'])) {
        // Return a JSON response with the user's details
        echo json_encode(array('status' => 'logged_in', 'username' => $_SESSION['username']));
    } else {
        // Return a JSON response indicating the user is not logged in
        echo json_encode(array('status' => 'logged_out'));
    }
}

// Define a function to handle user registration
function registerUser() {
    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check if the action is register
        if ($_POST['action'] == 'register') {
            // Check if all required fields are filled
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Sanitize user input
                $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
                $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
                $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

                // Check for password strength (minimum 8 characters, 1 uppercase, 1 lowercase, 1 number)
                if (strlen($password) >= 8 && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && preg_match('/\d/', $password)) {
                    // Hash the password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    // Prepare the SQL query to insert the user into the database
                    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
                    $stmt->bind_param('sss', $username, $email, $hashedPassword);

                    // Execute the query
                    if ($stmt->execute()) {
                        // Return a JSON response with a success message
                        echo json_encode(array('status' => 'success', 'message' => 'User registered successfully'));
                    } else {
                        // Return a JSON response with an error message
                        echo json_encode(array('status' => 'error', 'message' => 'Error registering user'));
                    }
                } else {
                    // Return a JSON response with an error message
                    echo json_encode(array('status' => 'error', 'message' => 'Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one number'));
                }
            } else {
                // Return a JSON response with an error message
                echo json_encode(array('status' => 'error', 'message' => 'Please fill in all required fields'));
            }
        }
    }
}

// Define a function to handle user login
function loginUser() {
    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check if the action is login
        if ($_POST['action'] == 'login') {
            // Check if all required fields are filled
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Sanitize user input
                $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
                $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

                // Prepare the SQL query to select the user from the database
                $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
                $stmt->bind_param('s', $username);

                // Execute the query
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the user exists
                if ($result->num_rows == 1) {
                    // Fetch the user's details
                    $user = $result->fetch_assoc();

                    // Check if the password is correct
                    if (password_verify($password, $user['password'])) {
                        // Log the user in
                        $_SESSION['username'] = $username;

                        // Return a JSON response with a success message
                        echo json_encode(array('status' => 'success', 'message' => 'User logged in successfully'));
                    } else {
                        // Return a JSON response with an error message
                        echo json_encode(array('status' => 'error', 'message' => 'Incorrect password'));
                    }
                } else {
                    // Return a JSON response with an error message
                    echo json_encode(array('status' => 'error', 'message' => 'User not found'));
                }
            } else {
                // Return a JSON response with an error message
                echo json_encode(array('status' => 'error', 'message' => 'Please fill in all required fields'));
            }
        }
    }
}

// Define a function to handle user logout
function logoutUser() {
    // Check if the user is logged in
    if (isset($_SESSION['username'])) {
        // Unset the session variables
        unset($_SESSION['username']);

        // Return a JSON response with a success message
        echo json_encode(array('status' => 'success', 'message' => 'User logged out successfully'));
    } else {
        // Return a JSON response with an error message
        echo json_encode(array('status' => 'error', 'message' => 'User not logged in'));
    }
}

// Check if the AJAX request is for checking session status
if (isset($_GET['action']) && $_GET['action'] == 'check_session') {
    checkSessionStatus();
} elseif (isset($_POST['action'])) {
    // Check if the AJAX request is for user registration
    if ($_POST['action'] == 'register') {
        registerUser();
    }
    // Check if the AJAX request is for user login
    elseif ($_POST['action'] == 'login') {
        loginUser();
    }
    // Check if the AJAX request is for user logout
    elseif ($_POST['action'] == 'logout') {
        logoutUser();
    }
}
?>