<?php
/**
 * Admin login API.
 *
 * POST /api/login.php
 * Content-Type: application/json
 * Body: {"username": "afrikhotel", "password": "admin123"}
 *
 * Uses the same PHP session as the web login page.
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    respond(200, [
        'success' => true,
        'name' => 'Afrik Hotel Management System API',
        'endpoint' => '/api/login.php',
        'method' => 'POST',
        'fields' => ['username', 'password'],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    respond(405, [
        'success' => false,
        'message' => 'Method not allowed. Use POST to log in.',
    ]);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    // Also accept normal form posts for simple testing tools.
    $input = $_POST;
}

$username = trim((string)($input['username'] ?? ''));
$password = (string)($input['password'] ?? '');

if ($username === '' || $password === '') {
    respond(400, [
        'success' => false,
        'message' => 'Username and password are required.',
    ]);
}

require_once __DIR__ . '/../config/database.php';

if (!isset($conn) || $conn->connect_error) {
    respond(500, [
        'success' => false,
        'message' => 'Database connection failed.',
    ]);
}

$stmt = $conn->prepare(
    'SELECT id, name, full_name, password, role, status
     FROM admin
     WHERE name = ? OR email = ?
     LIMIT 1'
);

if (!$stmt) {
    respond(500, [
        'success' => false,
        'message' => 'Login is unavailable right now.',
    ]);
}

$stmt->bind_param('ss', $username, $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (
    !$user ||
    ($user['status'] ?? '') === 'Inactive' ||
    !password_verify($password, $user['password'])
) {
    respond(401, [
        'success' => false,
        'message' => 'Invalid login name or password.',
    ]);
}

session_regenerate_id(true);
$_SESSION['admin_id'] = $user['id'];
$_SESSION['admin_username'] = $user['name'];
$_SESSION['admin_role'] = $user['role'];

respond(200, [
    'success' => true,
    'message' => 'Login successful.',
    'user' => [
        'id' => (int)$user['id'],
        'name' => $user['full_name'] ?: $user['name'],
        'role' => $user['role'],
    ],
]);
