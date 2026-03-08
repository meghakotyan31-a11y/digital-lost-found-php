<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $item_id = $conn->real_escape_string($data['item_id']);
    $proof = $conn->real_escape_string($data['proof']);
    $user_id = $_SESSION['user'];
    
    $sql = "INSERT INTO claims(item_id, user_id, proof) VALUES('$item_id', '$user_id', '$proof')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Claim request sent successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit claim.']);
    }
}
?>
