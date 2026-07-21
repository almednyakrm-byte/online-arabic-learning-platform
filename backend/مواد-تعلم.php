<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array('/materials', 'getMaterials'),
    'POST' => array('/materials', 'createMaterial'),
    'GET' => array('/materials/:id', 'getMaterial'),
    'PUT' => array('/materials/:id', 'updateMaterial'),
    'DELETE' => array('/materials/:id', 'deleteMaterial')
);

// Get route
$method = $_SERVER['REQUEST_METHOD'];
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = array_filter($route);
$uri = implode('/', $route);

// Get route parameters
$parameters = array();
foreach ($routes as $route => $callback) {
    if (strpos($uri, $route) === 0) {
        $parameters = explode('/', substr($uri, strlen($route)));
        break;
    }
}

// Call route callback
if (isset($routes[$method][$route])) {
    $callback = $routes[$method][$route];
    $callback($parameters);
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
}

// Get materials
function getMaterials() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM materials');
    $stmt->execute();
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($materials);
}

// Create material
function createMaterial($parameters) {
    global $pdo;
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $stmt = $pdo->prepare('INSERT INTO materials (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material created successfully'));
}

// Get material
function getMaterial($parameters) {
    global $pdo;
    if (count($parameters) != 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $id = $parameters[0];
    $stmt = $pdo->prepare('SELECT * FROM materials WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $material = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$material) {
        http_response_code(404);
        echo json_encode(array('error' => 'Material not found'));
        return;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($material);
}

// Update material
function updateMaterial($parameters) {
    global $pdo;
    if (count($parameters) != 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $id = $parameters[0];
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $stmt = $pdo->prepare('UPDATE materials SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material updated successfully'));
}

// Delete material
function deleteMaterial($parameters) {
    global $pdo;
    if (count($parameters) != 1) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $id = $parameters[0];
    $stmt = $pdo->prepare('DELETE FROM materials WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material deleted successfully'));
}
?>