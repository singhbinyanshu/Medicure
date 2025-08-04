<?php
include 'db.php'; // Database connection

header('Content-Type: application/json');

if (!$conn) {
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

$query = "SELECT * FROM medicine"; 
$result = mysqli_query($conn, $query);
$catquery = "SELECT DISTINCT(category) FROM medicine"; 
$catresult = mysqli_query($conn, $catquery);

if ($result) {
    $medicines = [];
   
    while ($row = mysqli_fetch_assoc($result)) {
        $medicines[] = $row;
    }
   
    echo json_encode( ["medicines"=> $medicines] );
} else {
    echo json_encode(["error" => "Failed to fetch data"]);
}

mysqli_close($conn);
