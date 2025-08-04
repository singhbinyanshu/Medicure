<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medisure"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the AJAX request
$id = $_POST['id'];

$sql = "DELETE FROM medicine where id= $id";
$stmt = $conn->query($sql);

if ($stmt) {
    echo "Record deleted successfully";
} else {
    echo "Error updating record: " . $conn->error . $sql;
}
?>