<?php
session_start();
include 'db.php'; // Database connection
// Ensure the user is logged in
if (!isset($_SESSION['name'])) {
    echo "<script>
            alert('Please log in first.');
            window.location.href = 'login.php';
          </script>";
    exit();
}



// Fetch delivery personnel details from session
$deliveryName = $_SESSION['name'];
$deliveryPhone = $_SESSION['phone'];
$deliveryEmail = $_SESSION['email'];
$deliveryAddress = isset($_SESSION['address']) ? $_SESSION['address'] : 'Address not available';

$servername = "localhost";
$username = "root";
$password = "";
$database = "medisure";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql =  "SELECT o.*,m.name as item_name FROM orders o left join medicine m on m.id=o.item_id where o.status='accepted' ";
$result = $conn->query($sql);

$sql =  "SELECT o.*,m.name as item_name FROM orders o left join medicine m on m.id=o.item_id where o.status='delivered' ";
$deliveryresult = $conn->query($sql);


?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Boy Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            background: rgba(255, 255, 255, 0.15);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            background: #ff8c00;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: transform 0.2s ease, background 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn:hover {
            background: #e67e00;
            transform: scale(1.05);
        }

        .dashboard {
            display: grid;
            gap: 1.5rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.2);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
        }

        h2 {
            font-size: 1.4rem;
            margin-bottom: 0.8rem;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: rgba(255, 255, 255, 0.3);
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 6px;
            border-left: 5px solid #ffcc00;
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .complete-btn {
            padding: 0.4rem 0.8rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .complete-btn:hover {
            background: #388E3C;
        }

        /* Profile Popup */
        .profile-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: none;
            backdrop-filter: blur(15px);
            color: #333;
        }

        .profile-popup h2 {
            color: #6a11cb;
        }

        .profile-popup p {
            margin: 0.5rem 0;
            font-size: 1rem;
            color: #444;
        }

        .close-btn {
            background: red;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            margin-top: 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .close-btn:hover {
            background: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        
<!-- Add this logout button in the header section next to the View Profile button -->
<header class="header">
    <h1>Welcome, <?php echo htmlspecialchars($deliveryName); ?></h1>
    <div>
        <button class="btn" id="view-profile">View Profile</button>
        <button class="btn logout-btn" id="logout-btn">Logout</button>
    </div>
</header>

<!-- Add this CSS in the existing style section -->
<style>
    /* ... existing styles ... */
    
    .header div {
        display: flex;
        gap: 10px;
    }
    
    .logout-btn {
        background: #ff3b30;
    }
    
    .logout-btn:hover {
        background: #d63030;
    }
</style>

<!-- Add this JavaScript at the end of your script section -->
<script>
    // ... existing script code ...
    
    document.getElementById("logout-btn").addEventListener("click", () => {
        window.location.href = "index.php";
    });
</script>
        <section class="dashboard">
            <div class="card">
                <h2>Pending Deliveries</h2>
                <ul id="pending-deliveries">
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <li>Order #<?= $row['id']?> - <?= $row['address']?> <button class="complete-btn" onclick="completeOrder(<?=$row['id'] ?>)">Complete</button> </li>
                    <?php } ?>
                    </ul>
            </div>

            <div class="card">
                <h2>Order History</h2>
                <ul id="order-history">
                <?php while ($row = $deliveryresult->fetch_assoc()) { ?>
                    <li>Order #<?= $row['id']?> - <?= $row['address']?></li>
                    <?php } ?>
                </ul>
            </div>
        </section>
    </div>

    <!-- Profile Popup -->
    <div class="profile-popup" id="profile-popup">
                <h2>My Profile</h2>
                <p>Name: <?php echo htmlspecialchars($deliveryName); ?></p>
                <p>Phone: <?php echo htmlspecialchars($deliveryPhone); ?></p>
                <p>Address: <?php echo htmlspecialchars($deliveryAddress); ?></p>
                <p>Email: <?php echo htmlspecialchars($deliveryEmail); ?></p>
                <button class="btn" onclick="closeProfile()">Close</button>
            </div>

    <script>
        function completeOrder(id) {
            
    fetch('update_delivery_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${encodeURIComponent(id)}`
    })
    .then(response => response.text())
    .then(data => {
        console.log(data);
            window.location.reload();
    })
    .catch(error => {
        console.error('Error:', error);
    });

        }

        document.getElementById("view-profile").addEventListener("click", () => {
            document.getElementById("profile-popup").style.display = "block";
        });

        function closeProfile() {
            document.getElementById("profile-popup").style.display = "none";
        }
    </script>
</body>
</html>
