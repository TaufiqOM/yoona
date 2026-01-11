<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting test...<br>";

require_once __DIR__ . '/app/autoload.php';

echo "Autoload loaded.<br>";

try {
    $db = Database::getInstance();
    echo "Database connected.<br>";
} catch (Exception $e) {
    echo "Database Error: " . $e->getMessage() . "<br>";
}

try {
    $user = new User();
    echo "User model loaded.<br>";
} catch (Exception $e) {
    echo "User Model Error: " . $e->getMessage() . "<br>";
}

echo "Test finished.";
