<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediSure Express</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --primary: #40b9b3;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --white: #ffffff;
            --shadow: rgba(0, 0, 0, 0.15);
        }

        body {
            background-color:rgba(44, 62, 80, 0.95);
            color: var(--dark);
            font-family: Arial, sans-serif;
            
        }

        /* Header */
        .header {
            background-color: rgba(44, 62, 80, 0.95);
            color: var(--white);
            padding: 3rem 2rem;
            height:120px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px var(--shadow);
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
        }

        /* Search Bar Container */
.search-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px; /* Reduced gap between input and button */
    margin-bottom: 0; /* Removed bottom margin */
}

/* Search Input */
.search-container input[type="text"] {
    width: 350px;
    padding: 12px;
    font-size: 1rem;
    border: 2px solid rgb(26, 119, 111);
    border-radius: 8px;
    outline: none;
}

/* Search Button */
.search-container button {
    background-color: rgb(9, 249, 229);
    color: black;
    border: none;
    padding: 12px 16px;
    font-size: 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
    font-weight: bold;
}

.search-container button:hover {
    background-color: rgb(9, 249, 229);
}

/* Navigation container */
.nav-options {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px; /* Reduced gap between elements */
    margin-top: 10px; /* Slightly reduced margin above */
}

/* General button styles */
.nav-options button,
.nav-options .dropdown-button {
    background-color: rgb(9, 249, 229);
    color: black;
    border: none;
    padding: 10px 14px; /* Same size padding as search button */
    font-size: 1rem; /* Same font size as search button */
    border-radius: 8px; /* Same border-radius as search button */
    cursor: pointer;
    transition: 0.3s ease;
    font-weight: bold;
}

/* Hover effect */
.nav-options button:hover,
.nav-options .dropdown-button:hover {
    background-color:rgb(9, 249, 229);
    transform: scale(1.05);
}

/* Dropdown Content */
.nav-options .dropdown-content {
    display: none;
    position: absolute;
    background-color: rgb(9, 249, 229);
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 8px;
}

/* Show the dropdown content on hover */
.nav-options .dropdown:hover .dropdown-content {
    display: block;
}

/* Dropdown links */
.nav-options .dropdown-content a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    font-size: 1rem;
}

/* Dropdown links hover effect */
.nav-options .dropdown-content a:hover {
    background-color: #e65c00;
}



/* Dropdown container */
.dropdown {
    position: relative;
    display: inline-block;
}

/* Dropdown button */
.dropdown-button {
    background-color: rgb(9, 249, 229);
    color: black;
    border: none;
    padding: 12px 20px;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
    font-weight: bold;
}

/* Hover effect for dropdown button */
.dropdown-button:hover {
    background-color: rgb(9, 249, 229);
}

/* Dropdown content */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: black;
    min-width: 180px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    overflow: hidden;
    z-index: 1000;
}

/* Dropdown content links */
.dropdown-content a {
    display: block;
    color: #333;
    padding: 12px 16px;
    text-decoration: none;
    font-size: 1rem;
    font-weight: bold;
    transition: 0.3s ease-in-out;
}

/* Hover effect for dropdown items */
.dropdown-content a:hover {
    background-color: rgb(9, 249, 229);
    color:black;
}

/* Show dropdown on hover */
.dropdown:hover .dropdown-content {
    display: block;
}


        /* Hero Section */
        .hero {
            background: rgb(9, 249, 229);
            padding: 2rem;
            max-width: 2000px;
            box-shadow: 0 4px 8px var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hero-content {
            flex: 1;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .hero-content p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: #666;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        .hero-buttons button {
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            cursor: pointer;
        }

        .primary-button {
            background: var(--primary);
            color: var(--white);
            border: none;
        }

        .secondary-button {
            background: var(--white);
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .hero-image {
            flex: 1;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 100vh; /* Full width */
            height: 100vh; /* Full viewport height */
            object-fit: cover; /* Maintain aspect ratio and cover full area */
        }


        /* Categories */
        .categories {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 0;
            padding-top: 0;
            margin: 1.5rem 0;
            background-color: #15a69a;
            padding: 20px;
        }

        .dropdown {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            backdrop-filter: blur(10px);
            padding: 0.7rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 130px;
            flex-wrap: wrap; /* Allows wrapping if needed */
            gap: 10px; 
            text-align: center;
        }

        .dropdown:hover {
            transform: translateY(3px);
        }

        .dropdown img {
            height: 110px;
            width: 110px;
            margin-bottom: 0.6rem;
            border: 2px solid var(--primary);
            padding: 1px;
        }

        .dropdown button {
            padding: 0.7rem 0.8rem;
            text-align: center;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            gap: 10rem;
            background-color: rgb(9, 249, 229);
            color: var(--white);
        }

        .dropdown button:hover {
            background: #359a94;
            transform: scale(1.05);
        }

        /* Dropdown Menu Styling */
        .dropdown-content {
            display: none;
            position: absolute;
            background: var(--white);
            min-width: 130px;
            box-shadow: 0 3px 6px var(--shadow);
            z-index: 10;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            overflow: hidden;
            gap:10rem;
        }

        .dropdown-content a {
            color: var(--dark);
            padding: 10px 12px;
            text-decoration: none;
            display: block;
            font-size: 0.7rem;
            transition: background 0.3s ease;
        }

        .dropdown-content a:hover {
            background: var(--light);
        }

        .dropdown:hover .dropdown-content {
            display: block;
            gap:10rem;
        }


        /* Slider */
        .slider-container {
            margin-bottom: 0;
            padding-bottom: 0;
        }

     
        /* Footer */
    .footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
    }

    .footer div {
            margin-bottom: 1rem;
    }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">MediSure Express</div>
    <!-- Search Bar -->
<div class="search-container">
    <form action="med_interface.php" method="GET">
        <input type="text" name="q" placeholder="Search medicine..." required>
        <button type="submit">🔍 Search</button>
    </form>
</div>

<!-- Navigation Options -->
<div class="nav-options">
    
    <div class="dropdown">
        <button class="dropdown-button">
        <span class="account-icon-text">👤 Account</span>
    </button>
        <div class="dropdown-content">
            <a href="role.php">Sign Up / Login</a>
            <a href="#">Help Center</a>
        </div>
    </div>
</div>

    </div>
</div>

            
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Online Pharmacy</h1>
            <p>Online medicine delivery is the process of ordering medications through a digital platform. From generic medicines to specialized treatments, we've got you covered.</p>
            <div class="hero-buttons">
                <button class="secondary-button" onclick="'">Shop Medicines</button>

            </div>
        </div>
        <div class="hero-image">
            <img src="image/image copy.png" alt="Pharmacist with medicine">
        </div>
    </section>

    <footer class="footer">
        <div>Company | About Us | Customers Speak | In the News | Career | Contact</div>
        <div>Our Policies | Terms and Conditions | Privacy Policy | Shipping Policy | Return Policy</div>
        <div>Shopping | Browse by A-Z | Browse by Manufacturers | Health Articles | Offers / Coupons</div>
        <div>Categories | Fitness | Personal Care | Ayurveda | Homeopathy | Treatments</div>
        <div>Social | Facebook | Twitter | LinkedIn | Youtube | Instagram</div>
        <p>&copy; 2025 MediSure Express. All rights reserved.</p>
    </footer>

    <script>
document.getElementById("searchForm").addEventListener("submit", function(event) {
    event.preventDefault();
    let query = document.getElementById("searchInput").value.trim();

    if (query === "") {
        alert("Please enter a medicine name.");
        return;
    }

    fetch("search.php?q=" + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            let resultContainer = document.getElementById("searchResults");
            resultContainer.innerHTML = ""; // Clear previous results
            
            if (data.length === 0) {
                resultContainer.innerHTML = "<p>No medicines found.</p>";
                return;
            }

            data.forEach(med => {
                let card = document.createElement("div");
                card.classList.add("card");
                card.innerHTML = `
                    <h4>${med.name}</h4>
                    <p class="price">₹${med.price}</p>
                    <p><strong>Expiry:</strong> ${med.expiry}</p>
                    <button onclick="openModal(${med.id})">View Details</button>
                `;
                resultContainer.appendChild(card);
            });
        })
        .catch(error => console.error("Error fetching search results:", error));
});
</script>

</body>
</html>
