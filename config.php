<?php
session_start();

// Define base URL
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));

// File paths
define('USERS_FILE', 'data/users.json');
define('INVENTORY_FILE', 'data/inventory.json');

// Ensure data directory exists
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}

// Initialize files if they don't exist
if (!file_exists(USERS_FILE)) {
    file_put_contents(USERS_FILE, json_encode([]));
}
if (!file_exists(INVENTORY_FILE)) {
    file_put_contents(INVENTORY_FILE, json_encode([]));
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Get current user's inventory
function getUserInventory($userId) {
    $inventory = json_decode(file_get_contents(INVENTORY_FILE), true);
    if (!$inventory) return [];
    
    return array_filter($inventory, function($item) use ($userId) {
        return isset($item['user_id']) && $item['user_id'] == $userId;
    });
}

// Get total value of user's inventory in Philippine Peso
function getInventoryValue($userId) {
    $inventory = getUserInventory($userId);
    $total = 0;
    
    foreach ($inventory as $item) {
        $total += $item['quantity'] * $item['price'];
    }
    
    return $total;
}

// Format currency in Philippine Peso
function formatPeso($amount) {
    return '₱' . number_format($amount, 2);
}
?>