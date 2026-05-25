<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$conn = getDB();

// Get ALL users
$result = $conn->query("SELECT id, fullname, email, created_at FROM users ORDER BY created_at DESC");
$users = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = [
            'id' => (int)$row['id'],
            'fullname' => $row['fullname'],
            'email' => $row['email'],
            'created_at' => $row['created_at']
        ];
    }
    $total = count($users);
    echo json_encode([
        'success' => true,
        'users' => $users,
        'total' => $total
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch users.']);
}

$conn->close();
?>