<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hire Labour</title>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e6f7ff;
            margin-top: 40px;
        }

        .container {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .page-header h1 {
            font-size: 32px;
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .logout-btn-container {
            display: flex;
            justify-content: flex-end;
        }

        .btn-danger {
            background-color: #ff4d4d;
            color: white;
            border-radius: 50px;
            font-weight: bold;
            padding: 12px 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #cc0000;
            transform: scale(1.05);
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            text-align: center;
            padding: 15px;
            font-size: 18px;
        }

        th {
            background-color: #00bcd4;
            color: white;
            letter-spacing: 1px;
            font-weight: bold;
        }

        tr {
            background-color: #f9f9f9;
            transition: background-color 0.3s ease;
        }

        tr:hover {
            background-color: #e2f7f7;
        }

        tr:nth-child(even) {
            background-color: #f1f1f1;
        }

        tr td {
            border-bottom: 1px solid #ddd;
        }

        /* Card effect for each row */
        .table-row-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .table-row-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        #t1 {
            animation: fadeIn 1s ease;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logout-btn-container">
        <a class="btn btn-danger" href="login.php" role="button">Logout</a>
    </div>

    <div class="page-header">
        <h1>Labor Reqest Dashboard</h1>
    </div>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Labour Name</th>
                <th>Hiring Person Name</th>
                <th>Name of Work</th>
                <th>Contact No</th>
                <th>Name of Work Place</th>
            </tr>
        </thead>
        <tbody>
            <?php
            require "backend/dbcon.php";
            $sql = "SELECT * FROM H_hirelabour";
            $res = mysqli_query($con, $sql);
            while ($r = mysqli_fetch_array($res)) {
                echo "<tr class='table-row-card' id='t1'>";
                echo "<td>" . $r[4] . "</td>";
                echo "<td>" . $r[2] . "</td>";
                echo "<td>" . $r[0] . "</td>";
                echo "<td>" . $r[1] . "</td>";
                echo "<td>" . $r[3] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Bootstrap JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</body>
</html>
