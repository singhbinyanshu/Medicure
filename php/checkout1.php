<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "medisure";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['confirm_order'])) {
    $email = $_POST['email'];
    $name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $date = date('Y-m-d');

    // Prepare the SQL statement before the HTML output
    if (!empty($_SESSION['cart'])) {
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $grandTotal += $item['price'] * $item['quantity'];
            
            // Corrected prepared statement
            $sql = $conn->prepare("INSERT INTO orders(item_id, c_name, no_of_items, price, o_date, phone, address, email, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $sts = 'PROCESSING';
            $sql->bind_param('sssssssss', $item['id'], $name, $item['quantity'], $item['price'], $date, $phone, $address, $email, $sts);
            
            if (!$sql->execute()) {
                echo "Error: " . $sql->error;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <header class="bg-green-600 text-white text-center py-4">
        <h1 class="text-3xl font-bold">Order Confirmation</h1>
    </header>
    <div class="container mx-auto mt-8 p-6 bg-white rounded-lg shadow-lg">
        <p class="text-xl mb-4">Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>
        <p>Phone: <?php echo htmlspecialchars($phone); ?></p>
        <p>Address: <?php echo htmlspecialchars($address); ?></p>
        
        <?php if (!empty($_SESSION['cart'])) { ?>
        <table class="w-full border-collapse border border-gray-300 mt-4">
            <thead>
                <tr>
                    <th class="border p-2">Item</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Price</th>
                    <th class="border p-2">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $grandTotal = 0; ?>
                <?php foreach ($_SESSION['cart'] as $item) { 
                    $itemTotal = $item['price'] * $item['quantity'];
                    $grandTotal += $itemTotal;
                ?>
                <tr>
                    <td class="border p-2"><?php echo htmlspecialchars($item['name']); ?></td>
                    <td class="border p-2"><?php echo $item['quantity']; ?></td>
                    <td class="border p-2">₹<?php echo number_format($item['price'], 2); ?></td>
                    <td class="border p-2">₹<?php echo number_format($itemTotal, 2); ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td colspan="3" class="border p-2 font-bold text-right">Grand Total:</td>
                    <td class="border p-2 font-bold">₹<?php echo number_format($grandTotal, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <?php } ?>

        <div class="mt-6 flex justify-between">
            <a href="med_interface.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Continue Shopping</a>
        </div>
    </div>

    <script>
        window.setTimeout(function() {
            window.location.replace('index.html');
        }, 10000);
    </script>
</body>
</html>
<?php 
    // Clear the cart after checkout
    unset($_SESSION['cart']);
} else {
    die("<p>Invalid Access!</p>");
}
?>
