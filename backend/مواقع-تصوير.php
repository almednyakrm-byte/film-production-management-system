<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Define table name
$table_name = 'مواقع_تصوير';

// Define columns
$columns = array('id', 'name', 'description', 'image');

// Define validation rules
$validation_rules = array(
    'name' => array('required' => true, 'max_length' => 255),
    'description' => array('max_length' => 255),
    'image' => array('max_length' => 255)
);

// Validate input data
foreach ($validation_rules as $column => $rules) {
    if (isset($input[$column])) {
        if (isset($rules['required']) && empty($input[$column])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Missing required field: ' . $column));
            exit;
        }
        if (isset($rules['max_length']) && strlen($input[$column]) > $rules['max_length']) {
            http_response_code(400);
            echo json_encode(array('error' => 'Field ' . $column . ' exceeds maximum length'));
            exit;
        }
    }
}

// Sanitize input data
foreach ($columns as $column) {
    if (isset($input[$column])) {
        $input[$column] = htmlspecialchars($input[$column]);
    }
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all records
    $stmt = $pdo->prepare("SELECT * FROM $table_name");
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return records
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Insert new record
    $stmt = $pdo->prepare("INSERT INTO $table_name (name, description, image) VALUES (:name, :description, :image)");
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':image', $input['image']);
    $stmt->execute();

    // Return new record
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $pdo->lastInsertId()));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update existing record
    $stmt = $pdo->prepare("UPDATE $table_name SET name = :name, description = :description, image = :image WHERE id = :id");
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':image', $input['image']);
    $stmt->execute();

    // Return updated record
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete existing record
    $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    // Return deleted record
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record deleted successfully'));
    exit;
}

// Return error response
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;