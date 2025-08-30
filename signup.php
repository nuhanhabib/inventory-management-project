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
    $userid = $_POST['userid'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Securely hash the password

    // Check if email is already used or if User ID and Email don't match
    if ($userid !== $email) {
        echo "<script>
                alert('User ID and Email must be the same. Please correct it.');
                window.history.back();
              </script>";
    } else {
        $sql_check = "SELECT * FROM users WHERE userid = ? OR email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("ss", $userid, $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            echo "<script>
                    alert('Error: This email is already in use. Please use a different one.');
                    window.history.back();
                  </script>";
        } else {
            // Prepare and execute SQL query
            $sql = "INSERT INTO users (userid, name, role, email, password) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $userid, $name, $role, $email, $password);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Account created successfully!');
                        window.location.href = 'login.html';
                      </script>";
            } else {
                echo "<script>
                        alert('Error: Could not create account. " . $stmt->error . "');
                        window.history.back();
                      </script>";
            }

            $stmt->close();
        }

        $stmt_check->close();
    }
}

$conn->close();
?>
