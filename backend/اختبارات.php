<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['role'];
$userID = $_SESSION['id'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get-all' => 'getAll',
    '/get-one' => 'getOne',
    '/create' => 'create',
    '/update' => 'update',
    '/delete' => 'delete'
);

// Route the request
$match = null;
foreach ($routes as $route => $method) {
    if (strpos($_SERVER['REQUEST_URI'], $route) !== false) {
        $match = $route;
        break;
    }
}

if (!$match) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
    exit;
}

// Call the corresponding method
$method = $routes[$match];
$result = call_user_func(array($this, $method), $inputData);

// Output the result
http_response_code($result['status']);
header('Content-Type: application/json');
echo json_encode($result['data']);

// Methods
function getAll() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM اختبارات');
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return array('status' => 200, 'data' => $result);
}

function getOne($inputData) {
    global $db;
    $id = $inputData['id'];
    $stmt = $db->prepare('SELECT * FROM اختبارات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$result) {
        return array('status' => 404, 'data' => array('error' => 'Not Found'));
    }
    return array('status' => 200, 'data' => $result);
}

function create($inputData) {
    global $db;
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        return array('status' => 400, 'data' => array('error' => 'Invalid request'));
    }
    
    // Sanitize input data
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // Insert data into database
    $stmt = $db->prepare('INSERT INTO اختبارات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return the inserted ID
    return array('status' => 201, 'data' => array('id' => $db->lastInsertId()));
}

function update($inputData) {
    global $db;
    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
        return array('status' => 400, 'data' => array('error' => 'Invalid request'));
    }
    
    // Sanitize input data
    $id = $inputData['id'];
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // Check if user is admin
    if ($userRole !== 'admin') {
        return array('status' => 403, 'data' => array('error' => 'Forbidden'));
    }
    
    // Update data in database
    $stmt = $db->prepare('UPDATE اختبارات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return the updated ID
    return array('status' => 200, 'data' => array('id' => $id));
}

function delete($inputData) {
    global $db;
    // Validate input data
    if (!isset($inputData['id'])) {
        return array('status' => 400, 'data' => array('error' => 'Invalid request'));
    }
    
    // Sanitize input data
    $id = $inputData['id'];
    
    // Check if user is admin
    if ($userRole !== 'admin') {
        return array('status' => 403, 'data' => array('error' => 'Forbidden'));
    }
    
    // Delete data from database
    $stmt = $db->prepare('DELETE FROM اختبارات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Return the deleted ID
    return array('status' => 200, 'data' => array('id' => $id));
}

?>