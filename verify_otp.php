<?php
// 1. Start the session
session_start();

// --- DATABASE CONNECTION ---
$servername = "localhost";
$username = "root"; // Your DB username
$password = "";     // Your DB password
$dbname = "maatrisetu_db"; // Your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}
// --- END DATABASE CONNECTION ---


// 2. Get the data from JavaScript
$data = json_decode(file_get_contents('php://input'), true);
$phone = $data['phone'];
$phone = preg_replace('/[^0-9]/', '', $phone); // Cleans the input
$otp = $data['otp'];

// 3. Check if session variables even exist
if (!isset($_SESSION['otp']) || !isset($_SESSION['phone'])) {
    echo json_encode(['success' => false, 'message' => 'OTP expired or not sent.']);
    exit;
}

// 4. Compare the submitted data to the SESSION data
if ($phone == $_SESSION['phone'] && $otp == $_SESSION['otp']) {
    
    // OTP is correct.
    $_SESSION['user_phone'] = $_SESSION['phone']; 
    unset($_SESSION['otp']); // Clear the OTP

    // --- THIS IS THE FIX ---
    // Changed 'user_id' to 'id' to match your table column.
    $stmt = $conn->prepare("SELECT id, fullName FROM users WHERE contactNumber = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // 2. Check if a row was found AND if fullName is not empty
    if ($row && !empty($row['fullName'])) {
        // USER EXISTS and profile is COMPLETE
        
        // Log them in
        $_SESSION['user_id'] = $row['id']; // Use 'id' here as well
        $_SESSION['user_name'] = $row['fullName'];
        
        // Tell JavaScript the user exists and is logged in
        echo json_encode(['success' => true, 'profile_complete' => true]);

    } else {
        // NEW USER or INCOMPLETE PROFILE
        
        // Tell JavaScript to show the "Complete Your Profile" form
        echo json_encode(['success' => true, 'profile_complete' => false]);
    }
    
    $stmt->close();
    $conn->close();

} else {
    // Failure: Invalid OTP
    echo json_encode(['success' => false, 'message' => 'Invalid OTP.']);
}
?>