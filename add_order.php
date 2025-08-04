<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "medisure";

// Database connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure POST request and required fields are set
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id'], $_POST['quantity'], $_POST['price'])) {
        $productId = intval($_POST['id']);
        $quantity = intval($_POST['quantity']);
        $price = floatval($_POST['price']);

        if (!isset($_SESSION['c_name'], $_SESSION['phone'], $_SESSION['address'])) {
            die("Error: Missing customer information. Please log in again.");
        }

        $c_name = $conn->real_escape_string($_SESSION['c_name']);
        $phone = $conn->real_escape_string($_SESSION['phone']);
        $address = $conn->real_escape_string($_SESSION['address']);
        $c_date = date('Y-m-d');
        $status = 'ordered';

        // Use prepared statements
        $stmt = $conn->prepare("INSERT INTO orders (item_id, c_name, no_of_items, price, o_date, phone, address, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("isidssss", $productId, $c_name, $quantity, $price, $c_date, $phone, $address, $status);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error: Missing required fields.";
    }
}
$conn->close();
?>
