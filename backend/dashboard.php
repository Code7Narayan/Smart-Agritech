<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'farmer') {
    header("Location: ../login.php"); // Redirect to login if not authenticated
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crop Health Identification</title>
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css">
    <style>
        /* Initial state for animation */
        .fade-in {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        /* Visible state */
        .fade-in.show {
            opacity: 1;
            transform: translateY(0);
        }

        .dropdown-menu a {
            color: #000;
            text-decoration: none;
        }

        .dropdown-menu a:hover {
            background-color: #f8f9fa;
            color: #007bff;
        }

        .navbar {
            background-color: #2E7D32;
            padding: 10px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .navbar .dropdown-menu {
            background-color: #fff;
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- Navigation Bar -->
    <?php include "list.php"; ?>
    <nav class="bg-green-700 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <img src="../img/logo1.png" alt="Logo" class="w-16 h-14">
                <a href="#" class="text-white text-2xl font-bold">Smart AgriTech</a>
            </div>
            <div class="hidden md:flex space-x-8 text-lg">
                <a href="../templates/Soil_Fertilizer.php" class="text-white hover:text-gray-300">Soil Testing</a>
                <a href="../templates/CropDisease.php" class="text-white hover:text-gray-300">Crop Disease Detection</a>
                <a href="..\Shopmodule\backend\index.php" class="text-white hover:text-gray-300">Market Place</a>
                <a href="..\Rental_services\backend\Rental_product.php" class="text-white hover:text-gray-300">Rent Equipment</a>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php echo $_SESSION['username']; ?>!
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="../profile.php">View Profile</a>
                        <a class="dropdown-item" href="settings.php">Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="../nav.php">Logout</a>
                    </div>
                </div>
            </div>
            <button class="md:hidden text-white mobile-menu-button">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
        <div class="hidden mobile-menu">
            <a href="../templates/Soil_Fertilizer.php" class="block text-white py-2">Soil Testing</a>
            <a href="../templates/CropDisease.php" class="block text-white py-2">Crop Disease Detection</a>
            <a href="..\Shopmodule\backend\index.php" class="block text-white py-2">Market Place</a>
            <a href="..\Rental_services\backend\Rental_product.php" class="block text-white py-2">Rent Equipment</a>
            <a href="logout.php" class="block text-white py-2">Log Out</a>
        </div>
    </nav>

    <!-- Hero Section -->
<div class="relative w-full h-[600px]">
    <img src="../img/crop2.jpg" alt="Crop" class="w-full h-full object-cover opacity-90">
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white bg-black bg-opacity-50">
        <h1 class="text-4xl font-bold">Empowering Farmers with Smart Technology</h1>
        <p class="mt-2 text-lg">Soil Testing, Disease Detection, Rental Services & Marketplace</p>
    </div>
</div>

    <!-- Services Section -->
    <section class="container mx-auto py-16 px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">

            <!-- Soil Testing -->
            <a href="../templates/Soil_Fertilizer.php"
                class="relative block rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300 fade-in">
                <img src="soiltest.jpg" class="w-full h-64 object-cover">
                <div class="bg-white p-6">
                    <h2 class="text-2xl font-bold text-green-700">Soil Testing</h2>
                    <p class="text-gray-700 mt-2">Test soil quality to ensure the best crop growth. Get real-time reports on nutrients, pH level, and moisture.</p>
                </div>
            </a>

            <!-- Crop Disease Detection -->
            <a href="../templates/CropDisease.php"
                class="relative block rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300 fade-in">
                <img src="crop.jpg" class="w-full h-64 object-cover">
                <div class="bg-white p-6">
                    <h2 class="text-2xl font-bold text-green-700">Crop Disease Detection</h2>
                    <p class="text-gray-700 mt-2">Use AI-based disease detection to identify early signs of crop diseases and get solutions instantly.</p>
                </div>
            </a>

            <!-- Farmer Rental Products -->
            <a href="..\Rental_services\backend\Rental_product.php"
                class="relative block rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300 fade-in">
                <img src="rental.jpg" class="w-full h-64 object-cover">
                <div class="bg-white p-6">
                    <h2 class="text-2xl font-bold text-green-700">Rent Equipment</h2>
                    <p class="text-gray-700 mt-2">Rent tractors, sprayers, and other farm equipment easily. Flexible rental plans at affordable rates.</p>
                </div>
            </a>

            <!-- Shopkeeper Marketplace -->
            <a href="..\Shopmodule\backend\index.php"
                class="relative block rounded-lg overflow-hidden shadow-lg transform hover:scale-105 transition duration-300 fade-in">
                <img src="fertilizzer.jpg" class="w-full h-64 object-cover">
                <div class="bg-white p-6">
                    <h2 class="text-2xl font-bold text-green-700">Market Place</h2>
                    <p class="text-gray-700 mt-2">Buy and sell agricultural products like fertilizers, pesticides, and seeds at the best market rates.</p>
                </div>
            </a>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-green-800 text-white text-center p-4">
        <?php include '../footer.php'; ?>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <script>
        // Mobile menu toggle
        document.querySelector(".mobile-menu-button").addEventListener("click", () => {
            document.querySelector(".mobile-menu").classList.toggle("hidden");
        });

        // Dropdown toggle custom JS
        document.querySelector('.dropdown-toggle').addEventListener('click', function(event) {
            var dropdownMenu = this.nextElementSibling; // Get the dropdown menu
            dropdownMenu.classList.toggle('show');
        });

        // Scroll animation using Intersection Observer
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show'); // Add the 'show' class when in view
                    observer.unobserve(entry.target); // Stop observing after animation
                }
            });
        }, { threshold: 0.3 });

        // Apply observer to all elements with 'fade-in' class
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
</body>

</html>
