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


    $sql =  "SELECT o.*,m.name as item_name FROM orders o left join medicine m on m.id=o.item_id ";
    $result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link rel="stylesheet" href="order-management.css">
    <link rel="stylesheet" href="styles.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<script src="script.js"></script>

<body>
    <div class="container" style="display: flex;">
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-chart-pie"></i>
                <span>Medisure Express</span>
            </div>
            <ul class="nav-menu">
                <li >
                    <a href="/minor/admin/" >
                        <i class="fas fa-th-large"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/minor/admin/inven.html"
                     <!-- onclick="loadPage('inven.html',this,true); return false;" -->
                     
                        <i class="fas fa-box"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li class="active">
                    <a href="/minor/admin/ordermanagement.php" 
                    <!-- onclick="loadPage('ordermanagement.html',this); return false;" -->
                    
                        <i class="fas fa-cog"></i>
                        <span>Order Management</span>
                    </a>
                </li>
                <li>
                    <a href="/minor/admin/customers.php" 
                    <!-- onclick="loadPage('customers.html',this); return false;" -->
                    
                        <i class="fas fa-user-friends"></i>
                        <span>Customers</span>
                    </a>
                </li>
        
            </ul>
        </div>
    <div class="order-container">
        <div class="order-header">
            <h2>Order Management</h2>
            <div class="header-actions">
                <div class="search-box">
                    
                </div>
                
            </div>
        </div>

       

       
        <div class="table-container">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="select-all">
                        </th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <input type="checkbox" class="order-checkbox">
                        </td>
                        <td>#ORD-<?= $row['id']; ?></td>
                        <td>
                            <div class="customer-info">
                    
                                <div>
                                    <h4><?= $row['c_name']; ?></h4>
                                    
                                </div>
                            </div>
                        </td>
                        <td><?= date_format(date_create($row['o_date']),"M d, Y"); ?></td>
                        <td>
                            <div class="order-items">
                                <span class="item-count"><?= $row['item_name']; ?> (<?= $row['no_of_items']; ?>)</span>
                                
                            </div>
                        </td>
                        <td>₹<?= $row['price']; ?></td>
                       
                        <td><span class="status-badge status-delivered"><?= ucfirst($row['status']); ?></span></td>
                        <td>
                            <div class="actions">
                                <div class="accept-box <?= $row['status']=='ordered'?  "":"accepted" ?>" <?= $row['status'] == 'ordered' ? "onclick='acceptFunction(this, {$row['id']})'" : "" ?>
                                id="acceptBtn">
                                    <i class="fas fa-check"></i>
                                    <span id="acceptText"><?= $row['status']=='ordered'?  "Accept":"Accepted" ?></span>
                                </div>
                            </div>
                        </td>
                    </tr>
            <?php } ?>
                    
                    
                </tbody>
            </table>
        </div>

       



    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.order-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
     

        
        </script>
</body>
</html>