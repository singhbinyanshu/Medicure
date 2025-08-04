<?php
    include 'db.php';
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
       
        $password = mysqli_real_escape_string($conn, $_POST["password"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
    
        // Check user using prepared statement
        $query = "SELECT * FROM admin WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $hashedPassword = $password;
    
            // Verify password
            if ($hashedPassword ==$row['password']) {
                $_SESSION["email"] = $email;
                header("Location: ./admin");
                //exit();
            } else {
                echo "<script>alert('Invalid password. Please try again.');</script>";
       
            }
        } else {
            echo "<script>alert('No user found with that email. Please register.');</script>";
    
        }
    }
    
    mysqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 20px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    
    <div class="container">
        <h1>Admin Login</h1>
        <form action="admin.php" method="POST">
       
            <label for="email">Email or Phone:</label>
            <input type="text" id="email" name="email" placeholder="Enter email or phone" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="submit">Login</button>
        </form>

        </form>
    </div>
</body>
</html>
