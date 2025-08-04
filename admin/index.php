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

// Query to get the 3 most recent orders
$sql = "SELECT o.*, m.name as item_name FROM orders o 
        LEFT JOIN medicine m on m.id=o.item_id 
        ORDER BY o.o_date DESC LIMIT 3";
$result = $conn->query($sql);

// You could also fetch statistics for the cards
$totalSalesQuery = "SELECT SUM(price) as total_sales FROM orders";
$totalSalesResult = $conn->query($totalSalesQuery);
$totalSales = 0;
if ($totalSalesResult && $row = $totalSalesResult->fetch_assoc()) {
    $totalSales = $row['total_sales'];
}

$customersQuery = "SELECT COUNT(DISTINCT c_name) as total_customers FROM orders";
$customersResult = $conn->query($customersQuery);
$totalCustomers = 0;
if ($customersResult && $row = $customersResult->fetch_assoc()) {
    $totalCustomers = $row['total_customers'];
}

$ordersQuery = "SELECT COUNT(*) as total_orders FROM orders";
$ordersResult = $conn->query($ordersQuery);
$totalOrders = 0;
if ($ordersResult && $row = $ordersResult->fetch_assoc()) {
    $totalOrders = $row['total_orders'];
}

$medicineQuery = "SELECT COUNT(*) as total_medicine FROM medicine";
$medicineResult = $conn->query($medicineQuery);
$totalMedicine = 0;
if ($medicineResult && $row = $medicineResult->fetch_assoc()) {
    $totalMedicine = $row['total_medicine'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container" style="display: flex;">
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-chart-pie"></i>
                <span>Medisure Express</span>
            </div>
            <ul class="nav-menu">
                <li class="active">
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
                <li>
                    <a href="/minor/admin/customers.php">
                        <i class="fas fa-user-friends"></i>
                        <span>Customers</span>
                    </a>
                </li>
            </ul>
        </div>
   
        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Header -->
            <div class="header">
                <div class="search-container">
                    
                </div>
                <div class="header-right">
                    <div class="header-icon">
                    
                    </div>
                    <div class="header-icon">
                    </div>
                    <div class="user-profile">
                      
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="dashboard">
                <div class="dashboard-header">
                    <h1>Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="stat-card blue">
                        <div class="stat-info">
                            <h3>Total Sales</h3>
                            <h2>₹<?= number_format($totalSales) ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="stat-card teal">
                        <div class="stat-info">
                            <h3>Customers</h3>
                            <h2><?= $totalCustomers ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="stat-card yellow">
                        <div class="stat-info">
                            <h3>Orders</h3>
                            <h2><?= $totalOrders ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                    <div class="stat-card red">
                        <div class="stat-info">
                            <h3>Medicine instock</h3>
                            <h2><?= $totalMedicine ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3>Recent Orders</h3>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0) { ?>
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?= $row['c_name']; ?></td>
                                            <td>#ORD-<?= $row['id']; ?></td>
                                            <td><?= date_format(date_create($row['o_date']), "m/d/Y"); ?></td>
                                            <td>₹<?= $row['price']; ?></td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center;">No recent orders found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>