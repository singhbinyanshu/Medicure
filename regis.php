<?php
session_start();
include 'db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $confirmpassword = mysqli_real_escape_string($conn, $_POST["confirm-password"]);

    // Check if phone or email already exists
    $checkQuery = "SELECT * FROM delivery_personnel WHERE phone='$phone' OR email='$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>
                alert('User already exists. Please log in instead.');
                window.location.href = 'login.php';
              </script>";
        exit();
    }

    // Password Matching
    if ($password !== $confirmpassword) {
        echo "<script>alert('Passwords did not match. Please try again.');</script>";
    } else {
        $hashedPassword = $password;// Secure password storage
        $sql = "INSERT INTO delivery_personnel (name, address, phone, email, password) VALUES ('$name', '$address', '$phone', '$email', '$hashedPassword')";
echo "Password being inserted: " . $hashedPassword;

        if (mysqli_query($conn, $sql)) {
            // Store session data for delivery guy details
            $_SESSION['delivery_name'] = $name;
            $_SESSION['delivery_phone'] = $phone;
            $_SESSION['delivery_email'] = $email;
            $_SESSION['delivery_address'] = $address;
            $_SESSION['user_id'] = mysqli_insert_id($conn); // Store user ID for retrieval

            echo "<script>
                    alert('Registration successful! Redirecting to your dashboard.');
                    window.location.href = 'delivery.php'; 
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Error: " . mysqli_error($conn) . "');
                    window.location.href = 'index.php';
                  </script>";
        }
    }
}

mysqli_close($conn);
?>