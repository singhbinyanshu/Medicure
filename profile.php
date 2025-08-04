<?php
    include 'db.php';

    if(isset($_POST["submit"])) {
        $name = $_POST["name"];
        $phone = $_POST["phone"];
        $address = $_POST["address"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirmpassword = $_POST["confirm-password"];

        if($password !== $confirmpassword) {
            echo "<script>alert('passwords did not match.')</script>";
        } else {
            $sql = "INSERT INTO delivery_personnel (name,address,phone,email,password)
            VALUES ('$name','$address','$phone','$email','$password')";

            if(mysqli_query($conn,$sql)) {
                echo "<script>alert('Delivery Personnel Registration Successfull');</script>";
                exit();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Boy Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .profile-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h1 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .profile-details p {
            margin: 10px 0;
            background: #f0f8ff;
            padding: 10px;
            border-radius: 6px;
        }
        .back-btn {
            background-color: #ff4500;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .back-btn:hover {
            background-color: #e03e00;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Delivery Boy Profile</h1>
        <div class="profile-details">
            <p><strong>ID:</strong> <?php echo $data['delivery_id']; ?></p>
            <p><strong>Name:</strong> <?php echo $data['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
            <p><strong>Address:</strong> <?php echo $data['address']; ?></p>
            <p><strong>Vehicle:</strong> <?php echo $data['vehicle']; ?></p>
            <p><strong>Total Deliveries:</strong> <?php echo $data['total_deliveries']; ?></p>
            <p><strong>Total Earnings:</strong> $<?php echo $data['total_earnings']; ?></p>
        </div>
        <a href="delivery.html" class="btn" id="backToDashboard">Go to Dashboard</a>
    </div>
</body>
</html>
