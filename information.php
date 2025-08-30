<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch User Details
$sql_users = "SELECT userid, name, role, email FROM users";
$result_users = $conn->query($sql_users);

// Fetch Supplier Details (ensure column names are correct)
$sql_suppliers = "SELECT Supplier_ID, Name, contact_number FROM supplier";
$result_suppliers = $conn->query($sql_suppliers);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real-Time User and Supplier Data</title>
    <link rel="stylesheet" href="information.css">
</head>
<body>
    <div class="container">
        <h1>Real-Time User and Supplier Data</h1>

        <h2>User Details</h2>
        <table class="details-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_users->num_rows > 0): ?>
                    <?php while ($user = $result_users->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['userid']) ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No user details found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h2>Supplier Details</h2>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Supplier ID</th>
                    <th>Name</th>
                    <th>Contact No</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_suppliers->num_rows > 0): ?>
                    <?php while ($supplier = $result_suppliers->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($supplier['Supplier_ID']) ?></td>
                            <td><?= htmlspecialchars($supplier['Name']) ?></td>
                            <td><?= htmlspecialchars($supplier['contact_number'] ?? 'N/A') ?></td> <!-- Corrected key -->
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No supplier details found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
