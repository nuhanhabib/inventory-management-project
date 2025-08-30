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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $supplier_id = $_POST['supplier_id'] ?? null;
    $name = $_POST['name'] ?? null;
    $contact_no = $_POST['contact_no'] ?? '';
    $description = $_POST['description'] ?? null;
    $item_id = $_POST['item_id'] ?? null;
    $total_delivery = $_POST['total_delivery'] ?? null;
    $delivery_date = $_POST['delivery_date'] ?? '';

    // Validate that item_id matches description
    $sql_validate_item = "SELECT * FROM items WHERE Item_ID = ? AND Description = ?";
    $stmt_validate_item = $conn->prepare($sql_validate_item);
    $stmt_validate_item->bind_param("is", $item_id, $description);
    $stmt_validate_item->execute();
    $result_validate_item = $stmt_validate_item->get_result();

    if ($result_validate_item->num_rows === 0) {
        echo "<script>
                alert('Invalid Item ID or Description. Please check and try again.');
                window.history.back();
              </script>";
        exit();
    }
    $stmt_validate_item->close();

    // Check if supplier_id exists
    $sql_check_supplier = "SELECT * FROM supplier WHERE supplier_id = ?";
    $stmt_check_supplier = $conn->prepare($sql_check_supplier);
    $stmt_check_supplier->bind_param("i", $supplier_id);
    $stmt_check_supplier->execute();
    $result_check_supplier = $stmt_check_supplier->get_result();

    if ($result_check_supplier->num_rows > 0) {
        // Supplier exists, validate name and contact_no
        $row = $result_check_supplier->fetch_assoc();
        if ($row['name'] !== $name || $row['contact_number'] !== $contact_no) {
            echo "<script>
                    alert('Supplier details do not match the existing record.');
                    window.history.back();
                  </script>";
            exit();
        }
    } else {
        // Add new supplier
        $sql_insert_supplier = "INSERT INTO supplier (supplier_id, name, contact_number) VALUES (?, ?, ?)";
        $stmt_insert_supplier = $conn->prepare($sql_insert_supplier);
        $stmt_insert_supplier->bind_param("iss", $supplier_id, $name, $contact_no);

        if (!$stmt_insert_supplier->execute()) {
            echo "<script>
                    alert('Error adding supplier: " . $stmt_insert_supplier->error . "');
                    window.history.back();
                  </script>";
            exit();
        }

        $stmt_insert_supplier->close();
    }

    $stmt_check_supplier->close();

    // Insert the delivery into supplier_deliveries table
    $sql_insert_delivery = "INSERT INTO supplier_deliveries (supplier_id, item_id, total_delivery, delivery_date) 
                            VALUES (?, ?, ?, ?)";
    $stmt_insert_delivery = $conn->prepare($sql_insert_delivery);
    $stmt_insert_delivery->bind_param("iiis", $supplier_id, $item_id, $total_delivery, $delivery_date);

    if ($stmt_insert_delivery->execute()) {
        // Update the Total_Quantity in the items table
        $sql_update_items = "UPDATE items SET total_quantity = total_quantity + ? WHERE item_id = ?";
        $stmt_update_items = $conn->prepare($sql_update_items);
        $stmt_update_items->bind_param("ii", $total_delivery, $item_id);

        if ($stmt_update_items->execute()) {
            echo "<script>
                    alert('Delivery data added successfully, and item quantity updated!');
                    window.location.href = 'supplier.html';
                  </script>";
        } else {
            echo "<script>
                    alert('Error updating item quantity: " . $stmt_update_items->error . "');
                    window.history.back();
                  </script>";
        }

        $stmt_update_items->close();
    } else {
        echo "<script>
                alert('Error adding delivery: " . $stmt_insert_delivery->error . "');
                window.history.back();
              </script>";
    }

    $stmt_insert_delivery->close();
}

$conn->close();
?>
