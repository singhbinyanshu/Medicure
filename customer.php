<?php
session_start();
include 'db.php'; // Ensure this file contains the database connection ($conn)

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST["submit"])) {
    $c_name = mysqli_real_escape_string($conn, $_POST["c_name"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $confirmpassword = mysqli_real_escape_string($conn, $_POST["confirm-password"]);

    // Check if phone or email already exists
    $checkQuery = "SELECT * FROM customers WHERE phone='$phone' OR email='$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>
                alert('User already exists. Please log in instead.');
                window.location.href = 'userlogin.php';
              </script>";
        exit();
    }

    // Validate password matching
    if ($password !== $confirmpassword) {
        echo "<script>alert('Passwords did not match. Please try again.'); window.location.href = 'customer.php';</script>";
        exit();
    }

    // Store the exact password (NOT RECOMMENDED FOR PRODUCTION)
    $sql = "INSERT INTO customers (c_name, address, phone, email, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $c_name, $address, $phone, $email, $password);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registration successful! Welcome to MediSure Express.');
                window.location.href = 'userlogin.php'; 
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error: " . $stmt->error . "');
                window.location.href = 'customer.php';
              </script>";
    }

    // Close statement and connection
    $stmt->close();
}

mysqli_close($conn);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>CUSTOMER</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        h2 {
            color: #ff9800;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            transition: border 0.3s ease-in-out;
        }

        input:focus {
            border-color: #ff9800;
            outline: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 12px;
            cursor: pointer;
            color: #ff9800;
        }

        button {
            background: #ff9800;
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
            transition: background 0.3s;
        }

        button:hover {
            background: #e68900;
        }

        .toggle {
            text-align: center;
            margin-top: 15px;
            color: #2c3e50;
        }

        .toggle a {
            color: #ff9800;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .toggle a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>CUSTOMER</h1>

        <!-- Signup Form -->
        <div id="signupForm">
            <h2>Sign Up</h2>
            <form action="customer.php" method="POST">
    <label for="c_name">Name:</label>
    <input type="text" id="c_name" name="c_name" required>

    <label for="phone">Phone:</label>
    <input type="tel" id="phone" name="phone" required>

    <label for="address">Address:</label>
    <input type="text" id="address" name="address" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" autocomplete="off" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <label for="confirm-password">Confirm Password:</label>
    <input type="password" id="confirm-password" name="confirm-password" required>

    <button type="submit" name="submit">Register</button>
</form>

            <div class="toggle">
                Already have an account? <a onclick="toggleForms()" href ="userlogin.php">Login here</a>


            </div>
    </div>
</body>
</html>
