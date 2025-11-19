<?php
session_start();
header('Content-Type: application/json');
ob_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Accept both JSON and multipart FormData
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$content = '';
$hasUpload = false;
$mediaUrl = null;
$mediaMime = null;
$mediaName = null;

if (stripos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
    $content = isset($data['content']) ? trim($data['content']) : '';
} else {
    // multipart/form-data
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $hasUpload = true;
    }
}

if ($content === '') {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Post content cannot be empty']);
    exit;
}

// Database connection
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

// Insert post
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user avatar
$stmt = $conn->prepare("SELECT profile_character_url FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$user_avatar = !empty($user_data['profile_character_url']) ? $user_data['profile_character_url'] : 'https://cdn-icons-png.flaticon.com/512/4140/4140047.png';
$stmt->close();

// Handle optional upload
if ($hasUpload) {
    $allowedExt = ['jpg','jpeg','png','gif','webp','pdf','doc','docx','mp4'];
    $origName = $_FILES['media']['name'];
    $tmpPath = $_FILES['media']['tmp_name'];
    $size = (int)$_FILES['media']['size'];
    $mime = mime_content_type($tmpPath);
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'File type not allowed']);
        exit;
    }

    // Size limits (approx): images <= 5MB, video <= 20MB, others <= 10MB
    $maxSize = 10 * 1024 * 1024; // default 10MB
    if (strpos($mime, 'image/') === 0) $maxSize = 5 * 1024 * 1024;
    if (strpos($mime, 'video/') === 0 || $ext === 'mp4') $maxSize = 20 * 1024 * 1024;
    if ($size > $maxSize) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'File too large']);
        exit;
    }

    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'posts';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }
    $safeBase = preg_replace('/[^A-Za-z0-9_\-.]/', '_', pathinfo($origName, PATHINFO_FILENAME));
    $filename = $safeBase . '_' . uniqid() . '.' . $ext;
    $destPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Failed to save file']);
        exit;
    }

    $mediaUrl = 'uploads/posts/' . $filename; // relative URL
    $mediaMime = $mime;
    $mediaName = $origName;
}

// Try to insert with media columns; fallback if table doesn't have them yet
$post_id = null;
if ($hasUpload) {
    $sql = "INSERT INTO posts (user_id, user_name, content, media_url, media_mime, media_name) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("isssss", $user_id, $user_name, $content, $mediaUrl, $mediaMime, $mediaName);
        if ($stmt->execute()) {
            $post_id = $conn->insert_id;
        }
        $stmt->close();
    }
}

if ($post_id === null) {
    // fallback without media
    $stmt = $conn->prepare("INSERT INTO posts (user_id, user_name, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $user_name, $content);
    if ($stmt->execute()) {
        $post_id = $conn->insert_id;
    } else {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Failed to create post']);
        exit;
    }
    $stmt->close();
}

ob_clean();
echo json_encode([
    'success' => true,
    'post' => [
        'id' => $post_id,
        'user_name' => $user_name,
        'user_avatar' => $user_avatar,
        'content' => $content,
        'likes' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'user_reaction' => 'none',
        'media_url' => $mediaUrl,
        'media_mime' => $mediaMime,
        'media_name' => $mediaName,
        'can_delete' => true,
    ]
]);
exit;