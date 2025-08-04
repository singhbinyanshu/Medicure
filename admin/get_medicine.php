<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medisure";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Prepare and execute query
    $stmt = $conn->query("SELECT * FROM medicine WHERE id = $id");
    
    if ($stmt->num_rows > 0) {
        // Output data as JSON
        $medicine = $stmt->fetch_assoc();
        echo json_encode($medicine);
    } else {
        echo json_encode(["error" => "Medicine not found"]);
    }
    
   
} else {
    echo json_encode(["error" => "No ID provided"]);
}

// Close connection
$conn->close();
?>