<?php
session_start();
header('Content-Type: application/json');
ob_start();

if (!isset($_SESSION['user_id'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$post_id = isset($data['post_id']) ? (int)$data['post_id'] : 0;
if ($post_id <= 0) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid post ID']);
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maatrisetu_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Verify ownership
$stmt = $conn->prepare("SELECT id FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result->fetch_assoc()) {
    $stmt->close();
    $conn->close();
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Not allowed']);
    exit;
}
$stmt->close();

// Delete related likes (if no FK cascade)
$stmt = $conn->prepare("DELETE FROM post_likes WHERE post_id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$stmt->close();

// Delete the post
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to delete post']);
    exit;
}
$stmt->close();
$conn->close();

ob_clean();
echo json_encode(['success' => true]);
exit;