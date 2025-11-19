<?php
session_start();
header('Content-Type: application/json');
ob_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    ob_clean();
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (empty($data['type']) || empty($data['date']) || empty($data['time'])) {
    ob_clean();
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$userId = $_SESSION['user_id'];
$type = trim($data['type']);
$date = trim($data['date']);
$time = trim($data['time']);
$description = isset($data['description']) ? trim($data['description']) : '';
$notifyRelative = isset($data['notifyRelative']) ? (bool)$data['notifyRelative'] : false;

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maatrisetu_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    ob_clean();
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Insert reminder
$stmt = $conn->prepare("INSERT INTO reminders (user_id, reminder_type, reminder_date, reminder_time, description, notify_relative) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssi", $userId, $type, $date, $time, $description, $notifyRelative);

if ($stmt->execute()) {
    $reminderId = $conn->insert_id;
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Reminder created successfully',
        'reminder' => [
            'id' => $reminderId,
            'type' => $type,
            'date' => $date,
            'time' => $time,
            'description' => $description,
            'notifyRelative' => $notifyRelative,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
    exit;
} else {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to create reminder']);
    exit;
}

$stmt->close();
$conn->close();