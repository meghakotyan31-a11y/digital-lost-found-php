<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config/db.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : 'all';
    
    // Get all items or search
    if ($action === 'all' || $action === 'search') {
        $keyword = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
        $sql = "SELECT items.*, users.name as poster_name, users.phone as poster_phone, users.email as poster_email FROM items LEFT JOIN users ON items.user_id = users.id";
        if (!empty($keyword)) {
            $sql .= " WHERE items.title LIKE '%$keyword%' OR items.description LIKE '%$keyword%' OR items.location LIKE '%$keyword%'";
        }
        $sql .= " ORDER BY items.date DESC";
        $result = $conn->query($sql);
        
        $items = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }
        echo json_encode(['success' => true, 'items' => $items]);
        exit;
    }
    
    // Get items for logged-in user (Dashboard)
    if ($action === 'my_items') {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated', 'items' => []]);
            exit;
        }
        $user_id = $_SESSION['user'];
        $result = $conn->query("SELECT items.*, users.name as poster_name, users.phone as poster_phone, users.email as poster_email FROM items LEFT JOIN users ON items.user_id = users.id WHERE items.user_id='$user_id' ORDER BY items.date DESC");
        $items = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }
        echo json_encode(['success' => true, 'items' => $items]);
        exit;
    }
}

if ($method === 'POST') {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $location = $conn->real_escape_string($_POST['location']);
    $date = $conn->real_escape_string($_POST['date']);
    $type = $conn->real_escape_string($_POST['type']); // 'lost' or 'found'
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = time() . '_' . $_FILES['image']['name']; // prevent overwrites
        if (!file_exists('../uploads')) {
            mkdir('../uploads', 0777, true);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
    }
    
    $user_id = $_SESSION['user'];
    
    $sql = "INSERT INTO items(title, description, location, date, image, type, user_id)
            VALUES('$title', '$desc', '$location', '$date', '$image', '$type', '$user_id')";
            
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => ucfirst($type) . ' item reported successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    exit;
}
?>
