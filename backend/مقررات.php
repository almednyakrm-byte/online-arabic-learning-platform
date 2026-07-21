<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!isset($input_data['id']) && !isset($input_data['name']) && !isset($input_data['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Sanitize input data
$input_data['name'] = trim($input_data['name']);
$input_data['description'] = trim($input_data['description']);

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all
if (isset($_GET['id'])) {
    // GET by id
    $stmt = $db->prepare('SELECT * FROM مقررات WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $result = $stmt->fetch();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
} elseif (isset($_GET['page']) && isset($_GET['limit'])) {
    // GET all with pagination
    $stmt = $db->prepare('SELECT * FROM مقررات LIMIT :limit OFFSET :offset');
    $stmt->bindParam(':limit', $_GET['limit']);
    $stmt->bindParam(':offset', ($_GET['page'] - 1) * $_GET['limit']);
    $stmt->execute();
    $result = $stmt->fetchAll();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
} else {
    // GET all
    $stmt = $db->prepare('SELECT * FROM مقررات');
    $stmt->execute();
    $result = $stmt->fetchAll();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}

// POST
if (isset($input_data['name']) && isset($input_data['description'])) {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Insert new record
    $stmt = $db->prepare('INSERT INTO مقررات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':description', $input_data['description']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Created successfully']);
}

// PUT
if (isset($input_data['id']) && isset($input_data['name']) && isset($input_data['description'])) {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Update existing record
    $stmt = $db->prepare('UPDATE مقررات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->bindParam(':name', $input_data['name']);
    $stmt->bindParam(':description', $input_data['description']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Updated successfully']);
}

// DELETE
if (isset($input_data['id'])) {
    // Check if user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Delete existing record
    $stmt = $db->prepare('DELETE FROM مقررات WHERE id = :id');
    $stmt->bindParam(':id', $input_data['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Deleted successfully']);
}

// Close database connection
$db = null;