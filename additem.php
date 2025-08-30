<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$servername = "localhost";
$username = "root"; // Default MySQL username
$password = ""; // Default MySQL password
$dbname = "inventory_management"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_description = trim($_POST['item-description']); // Get item description from form
    $quantity = $_POST['quantity']; // Get quantity from form

    // Check if the item description already exists (case insensitive)
    $sql_check = "SELECT * FROM items WHERE LOWER(`Description`) = LOWER(?)";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $item_description);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // Item already exists
        echo "<script>
                alert('The item already exists in the database.');
                window.history.back();
              </script>";
    } else {
        // Insert new item into the database
        $sql_insert = "INSERT INTO items (`Description`, `Total_Quantity`) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("si", $item_description, $quantity);

        if ($stmt_insert->execute()) {
            $last_inserted_id = $conn->insert_id; // Get the auto-generated item_id
            echo "<script>
                    alert('Item added successfully! Item ID: " . $last_inserted_id . "');
                    window.location.href = 'additem.html';
                  </script>";
        } else {
            echo "<script>
                    alert('Error adding item: " . $stmt_insert->error . "');
                    window.history.back();
                  </script>";
        }

        $stmt_insert->close(); // Close the insert statement
    }

    $stmt_check->close(); // Close the check statement
}

$conn->close(); // Close the connection
?>
