<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Define routes
$routes = [
    'GET' => [
        '/students' => function() {
            // Get all students
            $sql = 'SELECT * FROM طلاب';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($students);
        },
        '/student/:id' => function($id) {
            // Get student by ID
            $sql = 'SELECT * FROM طلاب WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$student) {
                http_response_code(404);
                echo json_encode(['error' => 'Student not found']);
                exit;
            }
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($student);
        }
    ],
    'POST' => [
        '/student' => function() {
            // Create new student
            $name = trim($inputData['name']);
            $email = trim($inputData['email']);
            $phone = trim($inputData['phone']);
            $sql = 'INSERT INTO طلاب (name, email, phone) VALUES (:name, :email, :phone)';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            if ($stmt->execute()) {
                http_response_code(201);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Student created successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to create student']);
            }
        }
    ],
    'PUT' => [
        '/student/:id' => function($id) {
            // Update student
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }
            $name = trim($inputData['name']);
            $email = trim($inputData['email']);
            $phone = trim($inputData['phone']);
            $sql = 'UPDATE طلاب SET name = :name, email = :email, phone = :phone WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Student updated successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to update student']);
            }
        }
    ],
    'DELETE' => [
        '/student/:id' => function($id) {
            // Delete student
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }
            $sql = 'DELETE FROM طلاب WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(['message' => 'Student deleted successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to delete student']);
            }
        }
    ]
];

// Get route and method from URL
$route = explode('/', $_SERVER['REQUEST_URI']);
$method = $_SERVER['REQUEST_METHOD'];
$method = strtoupper($method);
$route = array_filter($route);
$route = array_map('trim', $route);

// Check if route and method exist
if (isset($routes[$method][$route[0]])) {
    // Call route function
    $routes[$method][$route[0]](...array_slice($route, 1));
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}