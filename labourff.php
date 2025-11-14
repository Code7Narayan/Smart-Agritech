<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Labour Hiring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }
        img {
            border-radius: 15px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include("head.php"); ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-indigo-600">Assign Labor</h1>
            <input type="search" name="search" id="search" class="px-4 py-2 border rounded-lg shadow-sm w-64" placeholder="Search Labour Here" onkeyup="return search()">
        </div>
        
        <div class="grid md:grid-cols-3 gap-6">
            <?php
            require "backend/dbcon.php";
            $sql = "SELECT * FROM L_labour";
            $res = mysqli_query($con, $sql);
            while ($r = mysqli_fetch_array($res)) {
                $imagePath = "labour/" . $r[3];
                echo "<div class='bg-white p-4 rounded-lg shadow-lg card'>";
                echo "<img src='$imagePath' alt='Labour Image' onerror=\"this.onerror=null;this.src='default.jpg';\" class='w-full h-48 object-cover'>";
                echo "<h2 class='text-lg font-semibold mt-2 text-indigo-700'>" . htmlspecialchars($r[0]) . "</h2>";
                echo "<p class='text-gray-600'>" . htmlspecialchars($r[2]) . "</p>";
                echo "<p class='text-sm text-gray-500'>📞 " . htmlspecialchars($r[1]) . "</p>";
                echo "<p class='text-sm text-gray-500'>📍 " . htmlspecialchars($r[4]) . "</p>";
                echo "<a href='hirelabour.php?action=remove&pname=" . urlencode($r[0]) . "' class='mt-3 inline-block bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition'>Hire Labour</a>";
                echo "</div>";
            }
            mysqli_close($con);
            ?>
        </div>
    </div>

    <footer class="mt-10 py-6 bg-gray-200 text-center">
        <?php require "footer.php"; ?>
    </footer>
</body>
</html>
