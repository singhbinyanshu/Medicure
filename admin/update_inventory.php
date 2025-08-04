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
    $id=$_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $stocks = $_POST['stocks'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];
    
    // Prepare and bind
    $stmt = $conn->query("UPDATE medicine SET name='$name',price=$price,category='$category',stocks=$stocks,expiry='$expiry' WHERE id = $id ");
   
    
    // Execute the statement
    if ($stmt) {
        echo "Medicine updated successfully";
    } else {
        echo "Error: " . $conn->error;
    }
    
}
?>