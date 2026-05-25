<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$userId = $_SESSION['user_id'];
$conn = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save history
    $input = json_decode(file_get_contents('php://input'), true);
    
    $category = $conn->real_escape_string($input['category'] ?? '');
    $fromUnit = $conn->real_escape_string($input['from_unit'] ?? '');
    $toUnit = $conn->real_escape_string($input['to_unit'] ?? '');
    $inputValue = floatval($input['input_value'] ?? 0);
    $resultValue = floatval($input['result_value'] ?? 0);
    
    if (empty($category) || empty($fromUnit) || empty($toUnit)) {
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO conversion_history (user_id, category, from_unit, to_unit, input_value, result_value) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issddd", $userId, $category, $fromUnit, $toUnit, $inputValue, $resultValue);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Saved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save']);
    }
    $stmt->close();
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Load history
    $stmt = $conn->prepare("SELECT * FROM conversion_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = [
            'id' => (int)$row['id'],
            'category' => $row['category'],
            'from_unit' => $row['from_unit'],
            'to_unit' => $row['to_unit'],
            'input_value' => (float)$row['input_value'],
            'result_value' => (float)$row['result_value'],
            'created_at' => $row['created_at']
        ];
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'history' => $history]);
}

$conn->close();
?>