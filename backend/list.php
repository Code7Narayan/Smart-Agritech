<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart AgriTech</title>

    <!-- TailwindCSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-green-50 text-gray-900 flex flex-col min-h-screen relative">

    <!-- Overlay (Gray Transparent Background) -->
    <div id="menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden transition-opacity"></div>
    

    <!-- Sidebar -->
   
    <div id="sidebar" class="fixed top-0 left-[-280px] w-[280px] h-full bg-transparent bg-opacity-90 backdrop-blur-md shadow-lg transition-all duration-400 ease-in-out p-5 z-50">     
    <a href="#" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-gray hover:bg-opacity-20 hover:translate-x-2">
    <i class=" mr-3 "></i><img src="img/logo1.png" alt="Paris" style="width:79px;height:65px;">  
</a>

   </a>
        <a href="..\templates\Soil_Fertilizer.php" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 hover:translate-x-2">
       
            <i class="fa-solid fa-seedling mr-3 transition-transform duration-500 hover:rotate-180"></i>Soil Testing
        </a>
        <a href="..\templates\CropDisease.php" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 hover:translate-x-2">
            <i class="fa-solid fa-bug mr-3 transition-transform duration-500 hover:rotate-180"></i>Crop Disease
        </a>
        <a href="" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 hover:translate-x-2">
            <i class="fa-solid fa-store mr-3 transition-transform duration-500 hover:rotate-180"></i>Marketplace
        </a>
        <a href="#" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 hover:translate-x-2">
            <i class="fa-solid fa-tractor mr-3 transition-transform duration-500 hover:rotate-180"></i>Rent Equipment
        </a>
        <a href="#" class="flex items-center text-white text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-white hover:bg-opacity-20 hover:translate-x-2">
            <i class="fa-solid fa-user mr-3 transition-transform duration-500 hover:rotate-180"></i>Profile
        </a>
        <a href="#" class="flex items-center text-red-400 text-lg py-3 px-5 rounded-lg transition-all duration-300 hover:bg-red-500 hover:text-white">
            <i class="fa-solid fa-sign-out-alt mr-1"></i>Logout
        </a>
    </div>

    <!-- Menu Button -->
    <button id="menu-btn" class="absolute top-5 left-4 bg-green-800 text-white p-2 rounded-full text-2xl shadow-lg transition-all duration-300">
        ☰
    </button>

    <!-- Scroll to Top Button -->
    <button id="scrollToTop" class="hidden fixed bottom-5 right-5 bg-green-800 text-white p-3 rounded-full shadow-lg transition-all duration-300 hover:bg-green-900">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
        const sidebar = document.getElementById("sidebar");
        const menuBtn = document.getElementById("menu-btn");
        const menuOverlay = document.getElementById("menu-overlay");
        const scrollToTop = document.getElementById("scrollToTop");

        // Function to open sidebar
        function openMenu() {
            sidebar.classList.remove("left-[-280px]");
            sidebar.classList.add("left-0");
            menuOverlay.classList.remove("hidden");
        }

        // Function to close sidebar
        function closeMenu() {
            sidebar.classList.remove("left-0");
            sidebar.classList.add("left-[-280px]");
            menuOverlay.classList.add("hidden");
        }

        // Toggle menu on button click
        menuBtn.addEventListener("click", (event) => {
            event.stopPropagation(); // Prevent immediate closing
            if (sidebar.classList.contains("left-0")) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        // Close menu when clicking outside
        menuOverlay.addEventListener("click", closeMenu);
        document.addEventListener("click", (event) => {
            if (!sidebar.contains(event.target) && !menuBtn.contains(event.target)) {
                closeMenu();
            }
        });

        // Scroll to top functionality
        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                scrollToTop.classList.remove("hidden");
            } else {
                scrollToTop.classList.add("hidden");
            }
        });

        scrollToTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>

</body>
</html>
