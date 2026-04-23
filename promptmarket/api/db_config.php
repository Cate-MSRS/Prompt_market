<?php
// ===== Database Configuration =====
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'prompt_marketplace';

// Create connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    // Try creating the database if it doesn't exist
    $conn_init = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
    if ($conn_init->connect_error) {
        die(json_encode(['error' => 'Database connection failed: ' . $conn_init->connect_error]));
    }
    $conn_init->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn_init->close();
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Database connection failed']));
    }
}
$conn->set_charset('utf8mb4');

// Helper: JSON response
function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Helper: Get JSON body
function getJsonBody() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

// Session management
session_start();

function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        jsonResponse(['error' => 'Unauthorized'], 401);
    }
    return $_SESSION['user_id'];
}

function requireAdmin() {
    $userId = requireAuth();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        jsonResponse(['error' => 'Forbidden'], 403);
    }
    return $userId;
}
?>
