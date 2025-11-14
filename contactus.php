<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Team</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-white transition-colors duration-300">
    <div class="container mx-auto px-6 py-12">
        <!-- Toggle Button -->
        <div class="flex justify-end">
            <button id="theme-toggle" class="p-2 rounded-full bg-gray-300 dark:bg-gray-700">
                🌞
            </button>
        </div>

        <!-- Title -->
        <h2 class="text-4xl font-bold text-center mt-4">Meet Our Team</h2>
        <p class="text-center text-gray-600 dark:text-gray-400 mt-2">
            A group of passionate individuals driving innovation.
        </p>

        <!-- Team Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
            <!-- Team Member Card -->
            
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition-transform duration-300">
                <img src="yash.png" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-4 border-gray-700">
                <h3 class="text-xl font-semibold mt-4">Yash Kadav</h3>
                <p class="text-gray-600 dark:text-gray-400">Software Engineer</p>
                <div class="mt-4 flex justify-center gap-4">
                    <a href="#" class="text-blue-500 hover:text-blue-700">🔗</a>
                    <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">🔗</a>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition-transform duration-300">
                <img src="ns.jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-4 border-gray-700">
                <h3 class="text-xl font-semibold mt-4">Narayan Sangale</h3>
                <p class="text-gray-600 dark:text-gray-400">Software Engineer</p>
                <div class="mt-4 flex justify-center gap-4">
                    <a href="#" class="text-blue-500 hover:text-blue-700">🔗</a>
                    <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">🔗</a>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition-transform duration-300">
                <img src="shar.jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-4 border-gray-700">
                <h3 class="text-xl font-semibold mt-4">Shardul Mane</h3>
                <p class="text-gray-600 dark:text-gray-400">Software Engineer</p>
                <div class="mt-4 flex justify-center gap-4">
                    <a href="#" class="text-blue-500 hover:text-blue-700">🔗</a>
                    <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">🔗</a>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition-transform duration-300">
                <img src=".jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-4 border-gray-700">
                <h3 class="text-xl font-semibold mt-4">Sakshi Pawar</h3>
                <p class="text-gray-600 dark:text-gray-400">Software Engineer</p>
                <div class="mt-4 flex justify-center gap-4">
                    <a href="#" class="text-blue-500 hover:text-blue-700">🔗</a>
                    <a href="#" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">🔗</a>
                </div>
            </div>



            <!-- Repeat this block for each team member -->
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('theme-toggle');
        const root = document.documentElement;

        // Load theme from localStorage
        if (localStorage.getItem('theme') === 'dark') {
            root.classList.add('dark');
            toggleBtn.textContent = '🌙';
        }

        toggleBtn.addEventListener('click', () => {
            root.classList.toggle('dark');
            if (root.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
                toggleBtn.textContent = '🌙';
            } else {
                localStorage.setItem('theme', 'light');
                toggleBtn.textContent = '🌞';
            }
        });
    </script>
</body>
</html>
