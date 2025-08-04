<?php 
session_start();
include 'db.php'; // Ensure this file contains the database connection ($conn)

// Check if the connection works
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST["submit"])) {
    // Get user inputs and sanitize
    $identifier = mysqli_real_escape_string($conn, trim($_POST["identifier"]));
    $password = trim($_POST["password"]);

    // Check for email OR phone
    $sql = "SELECT * FROM customers WHERE email = '$identifier' OR phone = '$identifier'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row["password"]) {  // Remove this line later if using hashing
        // if (password_verify($password, $row["password"])) {  // Use this if passwords are hashed
            $_SESSION["c_name"] = $row["c_name"];
            $_SESSION["email"] = $row["email"];
            $_SESSION["phone"] = $row["phone"];
            $_SESSION["address"] = $row["address"];

            header("Location: index.html");
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='userlogin.php';</script>";
        }
    } else {
        echo "<script>alert('User not found! Please sign up first.'); window.location.href='userlogin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - CUSTOMER</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #9face6, #74ebd5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h1 {
            color: #2c3e50;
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
            box-sizing: border-box;
        }
        button {
            background: #4CAF50;
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
        }
        button:hover {
            background: #45a049;
        }
        .toggle {
            margin-top: 15px;
        }
        .toggle a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }
        .toggle a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <form action="userlogin.php" method="POST">
            <label for="identifier">Email or Phone:</label>
            <input type="text" id="identifier" name="identifier" placeholder="Enter email or phone" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            <button type="submit" name="submit">Login</button>
        </form>
        <div class="toggle">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
        <div class="toggle">
            Don't have an account? <a href="customer.php">Sign up here</a>
        </div>
    </div>
</body>
</html>
