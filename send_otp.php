<?php
// Start the session to store the OTP
session_start();

// Get the phone number from the JavaScript fetch request
$data = json_decode(file_get_contents('php://input'), true);
$phone = $data['phone'];

// Basic validation
if (!$phone) {
    echo json_encode(['success' => false, 'message' => 'Phone number is required.']);
    exit;
}

// Generate a 6-digit random OTP
$otp = rand(100000, 999999);

// Store the OTP and phone number in the session for verification
$_SESSION['otp'] = $otp;
$_SESSION['phone'] = $phone;

// This part is a placeholder for a real SMS service API call.
// For now, we log the OTP to the server's error log for testing.
error_log("OTP for " . $phone . " is " . $otp); 

// Send a success response back to the JavaScript
echo json_encode(['success' => true]);
?>