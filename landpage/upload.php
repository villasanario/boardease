<?php
// upload.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Database config
$host = "localhost";
$user = "root";
$pass = "";
$db = "boarding_house_finder";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo "DB Connection failed";
    exit;
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['image'])) {
    http_response_code(400);
    echo "No image received";
    exit;
}

// Clean and decode base64 image
$imgData = $data['image'];
$imgData = str_replace('data:image/png;base64,', '', $imgData);
$imgData = str_replace(' ', '+', $imgData);
$binaryData = base64_decode($imgData);

if ($binaryData === false) {
    http_response_code(400);
    echo "Invalid base64";
    exit;
}

// Save into database
$stmt = $conn->prepare("INSERT INTO imagess (imags) VALUES (?)");
$stmt->bind_param("s", $binaryData);

if ($stmt->execute()) {
    echo "Image saved!";
} else {
    http_response_code(500);
    echo "Insert failed";
}

$stmt->close();
$conn->close();
?>
