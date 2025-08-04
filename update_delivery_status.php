

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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

$sql = "UPDATE orders SET status = 'delivered' WHERE id = $id";
$stmt = $conn->query($sql);
$sql = "SELECT phone from orders WHERE id = $id";
$phone = $conn->query($sql)->fetch_assoc()['phone'];
$sql="SELECT email from customers where phone= '$phone' ";
$mailres=$conn->query($sql);
$mail=$mailres->fetch_assoc();



$to = $mail['email'];
$subject = "Delivery Successfull";
$message = "your package has been successfully delivered";
$headers = "From: christysibi7@gmail.com";

if(mail($to, $subject, $message, $headers)) {
} else {
    echo $to;
    echo "Failed to send email.";
    exit;
}

if ($stmt) {
    echo "Record updated successfully". $orderresult;
} else {
    echo "Error updating record: " . $conn->error . $sql;
}
?>