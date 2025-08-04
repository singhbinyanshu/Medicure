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

// Check if an ID is passed in the URL
$medicineDetails = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $medicineId = intval($_GET['id']);
    $medQuery = "SELECT * FROM medicine WHERE id = $medicineId";
    $medResult = $conn->query($medQuery);
    if ($medResult->num_rows > 0) {
        $medicineDetails = $medResult->fetch_assoc();
    }
}

// Fetch categories for dropdown
$categoryResult = $conn->query("SELECT DISTINCT category FROM medicine WHERE category IS NOT NULL AND TRIM(category) != ''");

// Handle search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$query = mysqli_real_escape_string($conn, $query);

// Handle category filtering
$categoryFilter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : 'All';

// SQL query to fetch medicines
if (!empty($query)) {
    $sql = "SELECT id, name, price, manufacture_date, expiry, description FROM medicine WHERE name LIKE '%$query%'";
} elseif ($categoryFilter !== "All") {
    $sql = "SELECT id, name, price, manufacture_date, expiry, description FROM medicine WHERE category = '$categoryFilter'";

} else {
    $sql = "SELECT id, name, price, manufacture_date, expiry, description FROM medicine";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background-color: #f5f5f5; color: #333; }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #ff6600;
            color: white;
        }
        header h1 { font-size: 1.8rem; }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        .search-form input {
            padding: 8px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .search-form button {
            padding: 8px 12px;
            background-color: white;
            color: #ff6600;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        
        .category-filter {
            margin: 20px 0;
            font-size: 1rem;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .medicine-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .purchase-box {
        width: 30%;
        padding: 20px;
        text-align: center;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .quantity-input {
        width: 60px;
        padding: 5px;
        margin: 10px 0;
    }

    .btn {
        display: block;
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    .add-to-cart {
        background: #28a745;
        color: white;
    }

    .buy-now {
        background: #ff5722;
        color: white;
    }

    .details-box {
        width: 65%;
        padding: 20px;
    }

    .back-link {
        display: block;
        margin-top: 10px;
        text-decoration: none;
        color: #007bff;
    }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .card h4 { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; }
        .price { color: green; font-weight: bold; font-size: 1.1rem; margin-bottom: 5px; }

        .no-results {
            text-align: center;
            font-size: 1.2rem;
            margin-top: 20px;
            color: red;
        }
        
        .details-box {
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>Medicine Portal</h1>

    <form action="med_interface.php" method="GET" class="search-form">
        <input type="text" name="q" placeholder="Search medicine..." value="<?= htmlspecialchars($query) ?>">
        <button type="submit">🔍 Search</button>
    </form>

    <a href="cart.php" class="cart-btn">🛒 View Cart</a>
</header>

<div class="container">

    <!-- Medicine Details Section -->
    <?php if ($medicineDetails): ?>
        <div class="medicine-container">
    <!-- Left Side: Quantity & Buttons -->
    <div class="purchase-box">
    <h1><?= htmlspecialchars($medicineDetails['name']); ?></h1>

    <label for="quantity"><strong>Quantity:</strong></label>
    <input type="number" id="quantity" name="quantity" value="1" min="1" class="quantity-input">
    
    <button class="btn add-to-cart" onclick="addToCart(<?= $medicineDetails['id']; ?>)">🛒 Add to Cart</button>
    <button class="btn buy-now" onclick="buyNow(<?= $medicineDetails['id']; ?>,<?= $medicineDetails['price']; ?>)">⚡ Buy Now</button>
</div>
<script>
function addToCart(productId) {
    let quantity = document.getElementById('quantity').value;

    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body:  `id=${encodeURIComponent(productId)}& quantity=${encodeURIComponent(quantity)}`
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            alert("Product added to cart!");
        } else {
            alert("Failed to add product to cart. Please try again.");
        }
    })
    .catch(error => console.error('Error:', error));
}
function buyNow(id,price) {
      const userConfirmed = confirm("Are you sure you want to proceed with the purchase?");
      if (userConfirmed) {
        fetch('add_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body:  `id=${encodeURIComponent(id)}&quantity=${encodeURIComponent(quantity)}&price=${encodeURIComponent(price)}`
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            window.location.reload();
        } else {
            alert(data);
        }
    })
    .catch(error => console.error('Error:', error));
      } else {
        alert("Purchase cancelled.");
      }
    }
</script>
    <!-- Right Side: Medicine Details -->
    <div class="details-box">
        <p><strong>Price:</strong> ₹<?= number_format($medicineDetails['price'], 2); ?></p>
        <p><strong>Manufacture Date:</strong> <?= htmlspecialchars($medicineDetails['manufacture_date']); ?></p>
        <p><strong>Expiry Date:</strong> <?= htmlspecialchars($medicineDetails['expiry']); ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($medicineDetails['description']); ?></p>
        <a href="med_interface.php" class="back-link">🔙 Back to list</a>
    </div>
</div>

    <?php else: ?>

        <?php if (!empty($query)): ?>
            <h2>Search Results for "<?= htmlspecialchars($query) ?>"</h2>
        <?php endif; ?>

        <form method="GET" class="category-filter">
            <label for="category">Filter by Category:</label>
            <select name="category" onchange="this.form.submit()">
                <option value="All">All</option>
                <?php while ($row = $categoryResult->fetch_assoc()) { ?>
                    <option value="<?= htmlspecialchars($row['category']); ?>" <?= ($categoryFilter == $row['category']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['category']); ?>
                    </option>
                <?php } ?>
            </select>
        </form>

        <div class="grid">
            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="card" onclick="window.location.href='med_interface.php?id=<?= $row['id']; ?>'">
                        <h4><?= htmlspecialchars($row['name']); ?></h4>
                        <p class="price">₹<?= number_format($row['price'], 2); ?></p>
                        <p><strong>Manufacture:</strong> <?= htmlspecialchars($row['manufacture_date']); ?></p>
                        <p><strong>Expiry:</strong> <?= htmlspecialchars($row['expiry']); ?></p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="no-results">No medicines found.</p>
            <?php } ?>
        </div>

    <?php endif; ?>

</div>

</body>
</html>

<?php $conn->close();?>
