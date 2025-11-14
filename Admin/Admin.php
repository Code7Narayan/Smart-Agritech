<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MG-Technology Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.10.3/cdn.min.js"></script>
    <script defer src="https://unpkg.com/feather-icons"></script>
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 to-gray-800 text-gray-200 font-sans">

    <nav class="bg-gradient-to-b from-gray-700 via-gray-800 to-gray-900 text-gray-400 shadow-md px-6 py-4 flex justify-between items-center">
        <button onclick="toggleSidebar()" class="md:hidden text-white text-2xl hover:text-gray-300 transition-colors">☰</button>
        <h1 class="text-xl font-semibold text-white">Smart Agritech Admin</h1>
        <div class="flex items-center space-x-4">
            <span class="flex items-center space-x-2">
                <i data-feather="user" class="text-gray-300"></i>
                <span class="text-sm">Admin</span>
            </span>
            <a href="../nav.php" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-2 rounded-lg shadow-md hover:from-purple-500 hover:to-indigo-500 transition-colors">Logout</a>
        </div>
    </nav>

    <div class="flex h-screen">
        <aside id="sidebar" class="fixed md:relative inset-y-0 left-0 w-64 bg-gray-800 text-gray-300 shadow-lg transform -translate-x-full md:translate-x-0 sidebar-transition">
            <div class="flex items-center justify-between p-4 border-b border-gray-700">
                <h2 class="text-lg font-semibold text-white">Menu</h2>
                <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-white transition-colors">✕</button>
            </div>
            <nav class="p-4">
                <ul class="space-y-2">
                    <li class="nav-link flex items-center space-x-2 p-3 rounded-md hover:bg-gray-700 hover:text-white transition-colors cursor-pointer" data-page="dashboard.html">
                        <i data-feather="home" class="text-gray-400"></i> <span>Dashboard</span>
                    </li>
                    <li class="nav-link flex items-center space-x-2 p-3 rounded-md hover:bg-gray-700 hover:text-white transition-colors cursor-pointer" data-page="users.html">
                        <i data-feather="users" class="text-gray-400"></i> <span>Users</span>
                    </li>
                    <li class="nav-link flex items-center space-x-2 p-3 rounded-md hover:bg-gray-700 hover:text-white transition-colors cursor-pointer" data-page="orders.html">
                        <i data-feather="shopping-cart" class="text-gray-400"></i> <span>Orders</span>
                    </li>
                    <li class="nav-link flex items-center space-x-2 p-3 rounded-md hover:bg-gray-700 hover:text-white transition-colors cursor-pointer" data-page="settings.html">
                        <i data-feather="settings" class="text-gray-400"></i> <span>Settings</span>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="flex-1 p-6">
            <nav class="flex bg-gradient-to-b from-gray-700 via-gray-800 to-gray-900 text-gray-400 shadow-lg rounded-lg overflow-hidden mb-4">
                <span class="nav-link flex items-center space-x-2 px-4 py-3 border-r border-gray-700 hover:text-purple-400 transition-colors cursor-pointer" data-page="home.html">
                    <i data-feather="home" class="text-gray-400"></i>
                    <span>Home</span>
                </span>
                <span class="nav-link flex items-center space-x-2 px-4 py-3 border-r border-gray-700 hover:text-white transition-colors cursor-pointer" data-page="product.php">
                    <i data-feather="truck" class="text-gray-400"></i>
                    <span>Rental Services</span>
                </span>
                <span class="nav-link flex items-center space-x-2 px-4 py-3 border-r border-gray-700 hover:text-white transition-colors cursor-pointer" data-page="shop_product.php">
                    <i data-feather="shopping-bag" class="text-gray-400"></i>
                    <span>Shop Product</span>
                </span>
                <span class="nav-link flex items-center space-x-2 px-4 py-3 hover:text-white transition-colors cursor-pointer" data-page="pass.php">
                    <i data-feather="user" class="text-gray-400"></i>
                    <span>Users Profile</span>
                </span>
            </nav>

            <div id="content" class="bg-white text-gray-800 p-6 rounded-lg shadow-md">
                <p>Select a section from the sidebar or navbar.</p>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }

        function loadPage(page) {
            fetch(page)
                .then(response => response.text())
                .then(data => {
                    const contentDiv = document.getElementById('content');
                    contentDiv.innerHTML = data;
                    const scripts = contentDiv.querySelectorAll('script');
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        if (oldScript.src) {
                            newScript.src = oldScript.src;
                            newScript.async = false;
                        } else {
                            newScript.textContent = oldScript.textContent;
                        }
                        document.body.appendChild(newScript);
                    });
                })
                .catch(error => console.error('Error loading page:', error));
        }

        document.querySelectorAll('.nav-link').forEach(item => {
            item.addEventListener('click', function () {
                loadPage(this.getAttribute('data-page'));
            });
        });

        feather.replace();
    </script>
</body>
</html>