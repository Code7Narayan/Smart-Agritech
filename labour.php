<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Labour Registration</title>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            padding-top: 50px;
        }

        .form-container {
            width: 50%;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .form-container legend {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group label {
            font-size: 16px;
            color: #555;
            margin-bottom: 10px;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            font-size: 14px;
            margin-bottom: 20px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.5);
        }

        .btn-primary {
            background-color: #3498db;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            color: #fff;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .form-group select {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group select:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.5);
        }

        .col-xs-8, .col-sm-8, .col-md-8, .col-lg-8 {
            display: flex;
            justify-content: center;
        }

        /* Styling for the logout button */
        .logout-btn {
            text-align: right;
            padding: 20px;
        }

        .logout-btn .btn {
            font-size: 14px;
            color: #fff;
            background-color: #e74c3c;
            border-radius: 5px;
        }

        .logout-btn .btn:hover {
            background-color: #c0392b;
        }

    </style>

    <script>
        function labour() {
            var a = document.getElementById("lname").value;
            var b = document.getElementById("number").value;
            var c = document.getElementById("laddress").value;
            var d = document.getElementById("lwork").value;
            var f = document.getElementById("txtpas").value;
            var g = document.getElementById("txtpass").value;
            if (f != g) {
                alert("Enter Same Password");
                return false;
            }
            if (b.length !== 10) {
                alert("Enter a Correct Mobile Number");
                return false;
            }
        }
    </script>
</head>
<body>

    <div class="logout-btn">
        <a href="login.php" class="btn">Back</a>
    </div>

    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2"></div>

    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
        <div class="form-container">
            <form action="backend/savelabour.php" method="POST" role="form" onsubmit="return labour()" enctype="multipart/form-data">
                <legend>Labour Registration</legend>

                <div class="form-group">
                    <label for="">Full Name</label>
                    <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter Full Name" required>
                </div>
                <div class="form-group">
                    <label for="">Mobile Number</label>
                    <input type="number" class="form-control" id="number" name="number" placeholder="Enter Mobile Number" required>
                </div>
                <div class="form-group">
                    <label for="">Labour Image</label>
                    <input type="file" class="form-control" id="file" name="file" placeholder="Enter Image" required>
                </div>

                <div class="form-group">
                    <label for="">Address</label>
                    <input type="text" class="form-control" id="laddress" name="laddress" placeholder="Enter Address" required>
                </div>
                <div class="form-group">
                    <label for="s">Work</label>
                    <select name="lwork" id="lwork" class="form-control" required>
                        <option value="Sowing or Planting">Sowing or Planting</option>
                        <option value="Cultivation Of Agricultural Land">Cultivation Of Agricultural Land</option>
                        <option value="Threshing">Threshing</option>
                        <option value="Spraying">Spraying</option>
                        <option value="Seeding">Seeding</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Labour</label>
                    <input type="text" class="form-control" name="utype" value="Labour" readonly="readonly" placeholder="Labour" required>
                </div>
                <div class="form-group">
                    <label for="username">User Name</label>
                    <input type="text" class="form-control" id="txtid" name="txtid" placeholder="Enter User Name" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="txtpas" name="txtpas" placeholder="Enter Password" required>
                </div>
                <div class="form-group">
                    <label for="password">Re-enter Password</label>
                    <input type="password" class="form-control" id="txtpass" name="txtpass" placeholder="Enter Password" required>
                </div>

                <button type="submit" name="save" value="save" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- Bootstrap JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>
</html>
