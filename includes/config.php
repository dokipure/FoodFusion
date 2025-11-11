<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost"; // server name
$username = "root"; // default username for local development
$password = ""; // default password for root user on local development
$dbname = "foodfusion"; // database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);

    echo "Connected successfully to the database";
}

