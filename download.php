<?php
session_start(); // Start a session for user tracking if needed
require 'includes/config.php';

// Ensure error reporting is enabled for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$recipe = $_GET['recipe'] ?? '';

$files = [
    'Classic_Italian' => 'images/download/Classic_Italian_Collection.png',
    'Asian' => 'images/download/Asian_fusion_recipes.png',
    'Sweet_Treats' => 'images/download/Sweet_Treats.png',
];

if (array_key_exists($recipe, $files)) {
    $file = $files[$recipe];

    if (file_exists($file)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    } else {
        die("Error: File not found.");
    }
} else {
    die("Error: Invalid request.");
}
?>
