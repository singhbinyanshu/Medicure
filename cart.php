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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id']) && isset($_POST['quantity'])) {
        $productId = $_POST['id'];
        $quantity = $_POST['quantity'];

        $query = "SELECT name, price FROM medicine WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $medicine = $result->fetch_assoc();
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $_SESSION['cart'][$productId] = [
            'id' => $productId,
            'name' => $medicine['name'],
            'price' => $medicine['price'],
            'quantity' => $quantity
        ];

        echo "success";
        exit;
    }
    
    if (isset($_POST['remove_id'])) {
        $removeId = $_POST['remove_id'];
        unset($_SESSION['cart'][$removeId]);
        echo "removed";
        exit;
    }

    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">

<header class="bg-green-600 text-white text-center py-4">
    <h1 class="text-3xl font-bold">Your Cart</h1>
</header>

<div class="container mx-auto mt-8 p-6 bg-white rounded-lg shadow-lg">
    <?php if (!empty($_SESSION['cart'])) { ?>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-green-500 text-white">
                    <th class="p-3 border">Medicine Name</th>
                    <th class="p-3 border">Price</th>
                    <th class="p-3 border">Quantity</th>
                    <th class="p-3 border">Total</th>
                    <th class="p-3 border">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $grandTotal = 0; 
                    // var_dump($_SESSION['cart']);
                ?>
                <?php foreach ($_SESSION['cart'] as $item) { ?>
                    <tr class="border text-center">
                        <td class="p-3"><?= htmlspecialchars($item['name']); ?></td>
                        <td class="p-3">₹<?= number_format($item['price'], 2); ?></td>
                        <td class="p-3"><?= $item['quantity']; ?></td>
                        <td class="p-3">₹<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td class="p-3">
                            <button class="bg-red-500 text-white px-3 py-1 rounded remove-btn" data-id="<?= $item['id']; ?>">Remove</button>
                        </td>
                    </tr>
                    <?php $grandTotal += $item['price'] * $item['quantity']; ?>
                <?php } ?>
                <tr class="font-bold text-lg">
                    <td colspan="3" class="p-3 text-right">Grand Total:</td>
                    <td colspan="2" class="p-3">₹<?= number_format($grandTotal, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <div class="mt-6">
            <a href="med_interface.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Continue Shopping</a>
        </div>
        <div class="mt-12 text-center">
            <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded buy-now">Buy Now</button>
        </div>
    <?php } else { ?>
        <p class="text-gray-600 text-center">Your cart is empty.</p>
        <div class="text-center mt-4">
            <a href="med_interface.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Shop Now</a>
        </div>
    <?php } ?>
</div>

<div id="checkout-form" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
    <div class="bg-white p-6 rounded shadow-lg w-1/3">
        <h2 class="text-2xl font-bold mb-4">Enter Delivery Details</h2>
        <form action="checkout1.php" method="POST">
            <label class="block mb-2">Name:</label>
            <input type="text" name="customer_name" class="w-full border p-2 mb-4" required>
            
            <label class="block mb-2">Address:</label>
            <input type="text" name="address" class="w-full border p-2 mb-4" required>
            
            <label class="block mb-2">Phone Number:</label>
            <input type="text" name="phone" class="w-full border p-2 mb-4" required>
            
            <label class="block mb-2">email:</label>
            <input type="text" name="email" class="w-full border p-2 mb-4" required>
            <input type="hidden" name="confirm_order" value="1">
            <button type="submit" name="place-order" class="bg-green-500 text-white px-4 py-2 rounded">Place Order</button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.remove-btn').forEach(button => {
        button.addEventListener('click', function() {
            let productId = this.getAttribute('data-id');
            fetch('cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `remove_id=${encodeURIComponent(productId)}`

            }).then(response => response.text()).then(data => {
                if (data.trim() === "removed") {
                    location.reload();
                }
            });
        });
    });

    document.querySelector('.buy-now').addEventListener('click', function() {
        document.getElementById('checkout-form').classList.remove('hidden');
    });
</script>

</body>
</html>
