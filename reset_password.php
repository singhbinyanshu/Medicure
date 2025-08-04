<?php 
session_start();
include 'db.php'; // Ensure this file contains the database connection ($conn)

// Check if the session exists
if (!isset($_SESSION['reset_email'])) {
    echo "<script>alert('Session expired! Try again.'); window.location.href='forgot_password.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = trim($_POST["new_password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    if ($new_password === $confirm_password) {
        $email = $_SESSION['reset_email'];
        $query = "UPDATE customers SET password = '$new_password' WHERE email = '$email'";
        
        if (mysqli_query($conn, $query)) {
            unset($_SESSION['reset_email']); // Clear session after password reset
            echo "<script>alert('Password updated successfully!'); window.location.href='userlogin.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating password. Try again.'); window.location.href='reset_password.php';</script>";
        }
    } else {
        echo "<script>alert('Passwords do not match!'); window.location.href='reset_password.php';</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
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
    </style>
</head>
<body>
    <div class="container">
        <h1>Reset Password</h1>
        <form action="reset_password.php" method="POST">
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>
            
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>
