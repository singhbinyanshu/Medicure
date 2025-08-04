<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medisure"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $category = $_POST['category'];
    $stocks = $_POST['stocks'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];
    
    // Prepare and bind
    $stmt = $conn->query("INSERT INTO medicine (name, category, stocks, price, expiry) VALUES (  '$name', '$category', $stocks, $price, '$expiry')");
   
    
    // Execute the statement
    if ($stmt) {
        echo "Medicine added successfully";
    } else {
        echo "Error: " . $conn->error;
    }
    
}
?>