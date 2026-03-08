<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config/db.php";

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) $data = $_POST;
    
    // Login
    if ($action === 'login') {
        $email = $conn->real_escape_string($data['email']);
        $password = $data['password'];
        
        $result = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['user'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                echo json_encode(['success' => true, 'message' => 'Login successful', 'user' => $row['name']]);
                exit;
            }
        }
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        exit;
    }
    
    // Register
    if ($action === 'register') {
        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $phone = isset($data['phone']) ? $conn->real_escape_string($data['phone']) : '';
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users(name, email, phone, password) VALUES('$name', '$email', '$phone', '$password')";
        if ($conn->query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Registration successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registration failed. Email might already exist.']);
        }
        exit;
    }
    
    // Logout
    if ($action === 'logout') {
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
        exit;
    }
}

// Get Current User (GET request)
if ($action === 'me') {
    if (isset($_SESSION['user'])) {
        echo json_encode(['logged_in' => true, 'user_id' => $_SESSION['user'], 'name' => $_SESSION['user_name'] ?? 'User']);
    } else {
        echo json_encode(['logged_in' => false]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>
