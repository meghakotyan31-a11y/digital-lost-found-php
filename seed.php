<?php
include "config/db.php";

echo "Starting Database Seeding...\n";

// Clear existing testing data to avoid conflicts, optional but safe for demo
$conn->query("TRUNCATE TABLE users");
$conn->query("TRUNCATE TABLE items");
$conn->query("TRUNCATE TABLE claims");

// 1. Create Demo User
$demo_name = "Rahul Sharma";
$demo_email = "demo@demo.com";
$demo_phone = "+91 98765 43210";
$demo_pass = password_hash("password", PASSWORD_DEFAULT);

$conn->query("INSERT INTO users (name, email, phone, password) VALUES ('$demo_name', '$demo_email', '$demo_phone', '$demo_pass')");
$user_id = $conn->insert_id;
echo "Demo User created: demo@demo.com / password\n";

// 2. Insert Dummy Items
$items = [
    [
        "title" => "Black Leather Wallet",
        "description" => "Brand: Woodland. Contains around ₹2000 cash, a PAN card, and a Delhi Metro Card.",
        "location" => "Rajiv Chowk Metro Station, New Delhi",
        "date" => "2023-10-01",
        "image" => "wallet.png",
        "type" => "lost",
        "user_id" => $user_id
    ],
    [
        "title" => "Silver Titan Watch",
        "description" => "Analogue silver watch with a metallic strap, classic design. A subtle scratch on the glass.",
        "location" => "MG Road, Bengaluru (Near Metro Station)",
        "date" => "2023-10-05",
        "image" => "watch.png",
        "type" => "found",
        "user_id" => $user_id
    ],
    [
        "title" => "Set of house keys",
        "description" => "3 keys on a red carabiner with a small dog keychain.",
        "location" => "Cafe Coffee Day, Connaught Place",
        "date" => "2023-10-02",
        "image" => "keys.png",
        "type" => "lost",
        "user_id" => $user_id
    ],
    [
        "title" => "iPhone 13 Blue",
        "description" => "Found a blue iPhone in a clear case. Power is off so I couldn't check contacts.",
        "location" => "DTC Bus Route 511, South Extension",
        "date" => "2023-10-06",
        "image" => "iphone.png",
        "type" => "found",
        "user_id" => $user_id
    ]
];

foreach ($items as $item) {
    $title = $item['title'];
    $desc = $item['description'];
    $location = $item['location'];
    $date = $item['date'];
    $type = $item['type'];
    $image = $item['image'];
    $uid = $item['user_id'];

    $conn->query("INSERT INTO items (title, description, location, date, image, type, user_id) 
                  VALUES ('$title', '$desc', '$location', '$date', '$image', '$type', '$uid')");
}

echo "Database successfully seeded with Indian context items (wallet, watch, keys, phone)!\n";
?>
