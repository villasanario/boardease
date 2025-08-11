<?php
// Make sure you have your session and database connection included
session_start();
include("../includes/db.php"); // IMPORTANT: Use your actual DB connection file path

header('Content-Type: application/json');

// --- 1. Security and Input Validation ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

if (empty($_POST['bh_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Boarding house ID not provided.']);
    exit;
}

// --- 2. Process Data ---
$user_id = $_SESSION['user_id'];
$bh_id = $_POST['bh_id'];

// --- 3. Database Interaction ---
// First, check if the item is already saved to prevent duplicates
$check_stmt = $conns->prepare("SELECT save_bhouse_id FROM save_bhouse WHERE user_id = ? AND bh_id = ?");
$check_stmt->bind_param("ss", $user_id, $bh_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // Item is already saved, which is a success from the user's perspective
    echo json_encode(['status' => 'success', 'message' => 'Item was already saved.']);
    $check_stmt->close();
    $conns->close();
    exit;
}
$check_stmt->close();

// If not saved, insert it
$insert_stmt = $conns->prepare("INSERT INTO save_bhouse (user_id, bh_id) VALUES (?, ?)");
$insert_stmt->bind_param("ss", $user_id, $bh_id);

if ($insert_stmt->execute()) {
    // --- 4. Send Response ---
    echo json_encode(['status' => 'success', 'message' => 'Item saved successfully!']);
} else {
    // Log the actual error for debugging, but don't show it to the user
    // error_log("Save failed: " . $insert_stmt->error);
    echo json_encode(['status' => 'error', 'message' => 'Could not save the item. Please try again.']);
}

$insert_stmt->close();
$conns->close();
?>