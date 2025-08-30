<?php
// Database connection details
$host = 'localhost';
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password
$dbname = 'inventory_management';

// Connect to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch items from the database (make sure to include 'Item_ID', 'description', and 'total_quantity')
$sql = "SELECT Item_ID, description, total_quantity FROM items";
$result = $conn->query($sql);

$items = [];

if ($result->num_rows > 0) {
    // Fetch all items
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
} else {
    $items = [];
}

// Close the connection
$conn->close();
?>
