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
        $stmt = $conn->query($query);
        $medicine = $stmt->fetch_assoc();
        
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
    <style>
        /* Global Styles */
        body {
            background-color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        /* Header Styles */
        header {
            background-color: #059669;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        header h1 {
            font-size: 1.875rem;
            font-weight: bold;
        }

        /* Container Styles */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1.5rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Table Styles */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .cart-table th {
            background-color: #10b981;
            color: white;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            text-align: center;
        }

        .cart-table td {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            text-align: center;
        }

        .cart-table .remove-btn {
            background-color: #ef4444;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 0.25rem;
            cursor: pointer;
        }

        /* Empty Cart Styles */
        .empty-cart {
            color: #6b7280;
            text-align: center;
            padding: 1rem;
        }

        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-blue {
            background-color: #3b82f6;
            color: white;
        }

        .btn-blue:hover {
            background-color: #2563eb;
        }

        .btn-orange {
            background-color: #f97316;
            color: white;
        }

        .btn-orange:hover {
            background-color: #ea580c;
        }

        .btn-green {
            background-color: #10b981;
            color: white;
        }

        .btn-green:hover {
            background-color: #059669;
        }

        /* Checkout Form Styles */
        #checkout-form {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(17, 24, 39, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .checkout-form-content {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 33.333%;
        }

        .checkout-form-content input {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
        }

        .checkout-form-content label {
            display: block;
            margin-bottom: 0.5rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
                padding: 1rem;
            }

            .checkout-form-content {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Your Cart</h1>
</header>

<div class="container">
    <?php if (!empty($_SESSION['cart'])) { ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $grandTotal = 0; ?>
                <?php foreach ($_SESSION['cart'] as $item) { ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']); ?></td>
                        <td>₹<?= number_format($item['price'], 2); ?></td>
                        <td><?= $item['quantity']; ?></td>
                        <td>₹<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                            <button class="remove-btn" data-id="<?= $item['id']; ?>">Remove</button>
                        </td>
                    </tr>
                    <?php $grandTotal += $item['price'] * $item['quantity']; ?>
                <?php } ?>
                <tr>
                    <td colspan="3">Grand Total:</td>
                    <td colspan="2">₹<?= number_format($grandTotal, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <div>
            <a href="med_interface.php" class="btn btn-blue">Continue Shopping</a>
        </div>
        <div>
            <button class="btn btn-orange buy-now">Buy Now</button>
        </div>
    <?php } else { ?>
        <p class="empty-cart">Your cart is empty.</p>
        <div>
            <a href="med_interface.php" class="btn btn-blue">Shop Now</a>
        </div>
    <?php } ?>
</div>

<div id="checkout-form">
    <div class="checkout-form-content">
        <h2>Enter Delivery Details</h2>
        <form action="checkout1.php" method="POST">
            <label>Name:</label>
            <input type="text" name="customer_name" required>
            
            <label>Address:</label>
            <input type="text" name="address" required>
            
            <label>Phone Number:</label>
            <input type="text" name="phone" required>
            
            <label>Email:</label>
            <input type="text" name="email" required>
            
            <input type="hidden" name="confirm_order" value="1">
            <button type="submit" name="place-order" class="btn btn-green">Place Order</button>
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
        document.getElementById('checkout-form').style.display = 'flex';
    });
</script>

</body>
</html>