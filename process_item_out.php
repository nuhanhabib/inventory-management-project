<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$servername = "localhost";
$username = "root"; // Replace with your MySQL username
$password = ""; // Replace with your MySQL password
$dbname = "inventory_management"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    // Check if item exists and has enough quantity
    $sql_check = "SELECT Total_Quantity FROM items WHERE Item_ID = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $item_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $row = $result_check->fetch_assoc();
        $available_quantity = $row['Total_Quantity'];

        if ($available_quantity >= $quantity) {
            // Update item quantity
            $sql_update = "UPDATE items SET Total_Quantity = Total_Quantity - ? WHERE Item_ID = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ii", $quantity, $item_id);

            if ($stmt_update->execute()) {
                echo "<script>
                        alert('Item successfully updated!');
                        window.location.href = 'itemout.html';
                      </script>";
            } else {
                echo "<script>
                        alert('Error updating item quantity: " . $stmt_update->error . "');
                        window.history.back();
                      </script>";
            }

            $stmt_update->close();
        } else {
            echo "<script>
                    alert('Insufficient quantity available. Current stock: " . $available_quantity . "');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('Item ID not found.');
                window.history.back();
              </script>";
    }

    $stmt_check->close();
}

$conn->close();
?>
