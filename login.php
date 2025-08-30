<?php
// Enable error reporting for debugging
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

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = $_POST['userid']; // User ID (email)
    $password = $_POST['password']; // Password

    // Prepare SQL query to check credentials
    $sql = "SELECT password FROM users WHERE userid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            // Start a session and store user information
            session_start();
            $_SESSION['userid'] = $userid;

            // Redirect to the user interface
            header("Location: interphase.html");
            exit;
        } else {
            // Invalid password
            echo "<script>
                    alert('Invalid password. Please try again.');
                    window.history.back();
                  </script>";
        }
    } else {
        // User ID not found
        echo "<script>
                alert('User ID not found. Please check your email or sign up.');
                window.history.back();
              </script>";
    }

    $stmt->close();
}

$conn->close();
?>
