<?php
session_start();
include 'db.php';  // Database connection

// Ensure user is logged in
if (!isset($_SESSION["email"])) {
    echo "<script>
            alert('Please sign up or log in first.');
            window.location.href = 'userlogin.php';
          </script>";
    exit();
}

// Fetch customer data from database
$email = mysqli_real_escape_string($conn, $_SESSION["email"]);

$sql = "SELECT * FROM customers WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    // Assign session variables with data from the database
    $_SESSION["c_name"] = $data["c_name"] ?? 'N/A';
    $_SESSION["phone"] = $data["phone"] ?? 'N/A';
    $_SESSION["address"] = $data["address"] ?? 'N/A';
    $_SESSION["vehicle"] = $data["vehicle"] ?? 'N/A';
    $_SESSION["total_deliveries"] = $data["total_deliveries"] ?? '0';
    $_SESSION["earnings"] = $data["earnings"] ?? '0';
} else {
    echo "<script>
            alert('User details not found. Please try again.');
            window.location.href = 'userlogin.php';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Profile | MediSure Express</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6dd5ed, #2193b0); 
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .profile-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
        }

        .profile-header {
            background-color: #4CAF50;
            color: #ffffff;
            padding: 15px;
            border-radius: 15px 15px 0 0;
            margin: -40px -40px 20px -40px;
        }

        .profile-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        .profile-info {
            text-align: left;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }

        .profile-info p {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            font-size: 1rem;
            color: #555;
        }

        .info-label {
            color: #4CAF50;
            font-weight: bold;
        }

        .logout-btn {
            background: #e74c3c;
            color: #ffffff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            font-size: 1rem;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["c_name"]); ?>!</h1>
        </div>

        <div class="profile-info">
            <p><span class="info-label">Email:</span> <?php echo htmlspecialchars($_SESSION["email"]); ?></p>
            <p><span class="info-label">Phone:</span> <?php echo htmlspecialchars($_SESSION["phone"]); ?></p>
            <p><span class="info-label">Address:</span> <?php echo htmlspecialchars($_SESSION["address"]); ?></p>
            <p><span class="info-label">Vehicle:</span> <?php echo htmlspecialchars($_SESSION["vehicle"]); ?></p>
            <p><span class="info-label">Total Deliveries:</span> <?php echo htmlspecialchars($_SESSION["total_deliveries"]); ?></p>
            <p><span class="info-label">Total Earnings:</span> $<?php echo htmlspecialchars($_SESSION["earnings"]); ?></p>
        </div>

        <form action="logout.php" method="POST">
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
