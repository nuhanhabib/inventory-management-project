<?php
// Database connection details
$host = 'localhost'; // Database host
$username = 'root'; // Database username
$password = ''; // Database password
$dbname = 'inventory_management'; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to check items with stock below 3
$sql = "SELECT Description, Total_Quantity FROM items WHERE Total_Quantity < 3";
$result = $conn->query($sql);

$alerts = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $alerts[] = "Alert! {$row['Description']} has only {$row['Total_Quantity']} in stock. Please restock.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Backup and Restore</title>
    <link rel="stylesheet" href="inventory_style.css"> <!-- Updated CSS file name -->
</head>
<body>
    <div class="container">
        <h1>Inventory Management</h1>
        <h2>Backup and Restore</h2>
        
        <?php if (!empty($alerts)): ?>
            <div class="alert">
                <?php foreach ($alerts as $alert): ?>
                    <p><?php echo $alert; ?></p>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>All items are sufficiently stocked.</p>
        <?php endif; ?>
        
        <!-- Additional functionality for backup and restore can be added here -->
    </div>
</body>
</html>