<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user ID
    echo json_encode(['status' => 'logged_in', 'user_id' => $_SESSION['user_id']]);
    exit;
}

// Check if the user is attempting to register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'register') {
    // Check if the required fields are present
    if (!isset($_POST['username'], $_POST['email'], $_POST['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = $db->prepare('SELECT * FROM users WHERE username = :username OR email = :email');
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->execute();
    if ($query->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'Username or email already taken']);
        exit;
    }

    // Hash the password using password_hash()
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $query = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->bindParam(':password', $hashed_password);
    $query->execute();

    // Return a JSON response with the user's ID
    $user_id = $db->lastInsertId();
    echo json_encode(['status' => 'success', 'user_id' => $user_id]);
    exit;
}

// Check if the user is attempting to login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'login') {
    // Check if the required fields are present
    if (!isset($_POST['username'], $_POST['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Query the database to retrieve the user's hashed password
    $query = $db->prepare('SELECT password FROM users WHERE username = :username');
    $query->bindParam(':username', $username);
    $query->execute();
    $user = $query->fetch();

    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Log the user in by setting their user ID in the session
        $_SESSION['user_id'] = $username;
        echo json_encode(['status' => 'success', 'user_id' => $username]);
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
        exit;
    }
}

// Check if the user is attempting to logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'logout') {
    // Log the user out by destroying their session
    session_destroy();
    echo json_encode(['status' => 'success']);
    exit;
}

// If none of the above conditions are met, return a JSON response with an error message
echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
exit;