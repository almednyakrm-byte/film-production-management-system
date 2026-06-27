<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/list' => 'list',
    '/create' => 'create',
    '/read/:id' => 'read',
    '/update/:id' => 'update',
    '/delete/:id' => 'delete',
];

// Route the request
$match = null;
foreach ($routes as $route => $method) {
    if (strpos($_SERVER['REQUEST_URI'], $route) === 0) {
        $match = $method;
        break;
    }
}

// Handle request
if ($match === 'list') {
    list($result, $status) = listMachines();
} elseif ($match === 'create') {
    list($result, $status) = createMachine($input);
} elseif ($match === 'read') {
    list($result, $status) = readMachine($input['id']);
} elseif ($match === 'update') {
    list($result, $status) = updateMachine($input['id'], $input);
} elseif ($match === 'delete') {
    list($result, $status) = deleteMachine($input['id']);
}

// Output response
http_response_code($status);
header('Content-Type: application/json');
echo json_encode($result);

// Functions
function listMachines() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM machines');
    $stmt->execute();
    $machines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return ['machines' => $machines, 'status' => 200];
}

function createMachine($input) {
    global $pdo;
    // Validate and sanitize input
    if (!isset($input['name']) || !isset($input['description'])) {
        return ['error' => 'Invalid input', 'status' => 400];
    }
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        return ['error' => 'Forbidden', 'status' => 403];
    }

    // Insert machine
    $stmt = $pdo->prepare('INSERT INTO machines (name, description) VALUES (:name, :description)');
    $stmt->execute([':name' => $name, ':description' => $description]);
    return ['message' => 'Machine created successfully', 'status' => 201];
}

function readMachine($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM machines WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $machine = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$machine) {
        return ['error' => 'Machine not found', 'status' => 404];
    }
    return ['machine' => $machine, 'status' => 200];
}

function updateMachine($id, $input) {
    global $pdo;
    // Validate and sanitize input
    if (!isset($input['name']) || !isset($input['description'])) {
        return ['error' => 'Invalid input', 'status' => 400];
    }
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        return ['error' => 'Forbidden', 'status' => 403];
    }

    // Update machine
    $stmt = $pdo->prepare('UPDATE machines SET name = :name, description = :description WHERE id = :id');
    $stmt->execute([':name' => $name, ':description' => $description, ':id' => $id]);
    return ['message' => 'Machine updated successfully', 'status' => 200];
}

function deleteMachine($id) {
    global $pdo;
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        return ['error' => 'Forbidden', 'status' => 403];
    }

    // Delete machine
    $stmt = $pdo->prepare('DELETE FROM machines WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return ['message' => 'Machine deleted successfully', 'status' => 200];
}