<?php
header('Content-Type: application/json');

$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$users = [
    1 => ["name" => "Alice Johnson", "email" => "alice@cyber.com", "age" => 25],
    2 => ["name" => "Bob Smith", "email" => "bob@cyber.com", "age" => 30],
    3 => ["name" => "Charlie Brown", "email" => "charlie@cyber.com", "age" => 28]
];

if (isset($users[$userId])) {
    echo json_encode($users[$userId]);
} else {
    echo json_encode(['error' => 'User not found']);
}
?>