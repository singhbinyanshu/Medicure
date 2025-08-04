<?php
$servername = "localhost";
$username = "root"; // Change if different
$password = ""; // Change if different
$dbname = "medisure"; // Change to your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders from the database
$sql = "SELECT status, c_name, no_of_items, price, o_date, phone FROM orders";
$result = $conn->query($sql);

$orders = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div id="ordersList">
        <h2>Order History</h2>
        <table>
            <tr>
                <th>Customer Name</th>
                <th>Number of Items</th>
                <th>Total Price</th>
                <th>Order Date</th>
                <th>Customer Phone</th>
                <th>Status</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['c_name']) ?></td>
                <td><?= htmlspecialchars($order['no_of_items']) ?></td>
                <td><?= htmlspecialchars($order['price']) ?></td>
                <td><?= htmlspecialchars($order['o_date']) ?></td>
                <td><?= htmlspecialchars($order['phone']) ?></td>
                <td><?= htmlspecialchars($order['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>
</html>
