<?php
session_start(); // Start session for cart functionality

$servername = "localhost";
$username = "root";
$password = "";
$database = "medisure";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql =  "SELECT *  FROM customers";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
    <link rel="stylesheet" href="customer-management.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container" style="display: flex;">
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-chart-pie"></i>
                <span>Medisure Express</span>
            </div>
            <ul class="nav-menu">
                <li>
                    <a href="/minor/admin/">

                        <i class="fas fa-th-large"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/minor/admin/inven.html">
                        <i class="fas fa-box"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li>
                    <a href="/minor/admin/ordermanagement.php">
                        <i class="fas fa-cog"></i>
                        <span>Order Management</span>
                    </a>
                </li>
                <li class="active">
                    <a href="/minor/admin/customers.php">
                        <i class="fas fa-user-friends"></i>
                        <span>Customers</span>
                    </a>
                </li>

            </ul>
        </div>
        <div class="customer-container">
            <div class="customer-header">
                <h2>Customer Management</h2>
                <div class="header-actions">
                    <div class="search-box">
                        
                       
                    </div>

                </div>
            </div>



            <div class="customer-stats">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Customers</h3>
                        <p><?= $result->num_rows ?></p>
                    </div>
                </div>





            </div>

            <div class="table-container">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="select-all">
                            </th>

                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>



                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="customer-checkbox">
                                </td>

                                <td>
                                    <div class="customer-info">

                                        <div>
                                            <h4><?= ucfirst($row['c_name']) ?></h4>

                                        </div>
                                    </div>
                                </td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td class="address-cell"><?= $row['address'] ?></td>



                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>

   
</body>

</html>