<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Product</title>

    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(to bottom right, rgb(206, 126, 86), rgb(115, 194, 88));
            font-family: 'Poppins', sans-serif;
        }

        .panel-success {
            border-color: rgb(120, 118, 118);
            border-radius: 15px;
            overflow: hidden;
        }

        .panel-heading {
            background-color: rgb(0, 0, 0);
            color: white;
            font-size: 24px;
            text-align: center;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }

        .panel-body {
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 15px 15px;
        }

        .form-control {
            border-radius: 25px;
            margin-bottom: 15px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
            padding: 12px 20px;
            font-size: 16px;
        }

        .form-group label {
            font-weight: bold;
            color: #333;
        }

        .btn-primary {
            background-color: #43a047;
            border: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #388e3c;
        }

        .container {
            width: 50%;
            margin: auto;
            padding: 40px;
        }

        select.form-control {
            background-color: #f1f1f1;
            font-size: 16px;
            padding: 10px;
        }

        .razorpay-payment-button {
            display: none;
            /* Hide the default Razorpay button */
        }

        .alert {
            margin-top: 20px;
            border-radius: 25px;
        }
    </style>
</head>

<body>

    <?php
    require "dbcon.php";
    if (isset($_GET["action"])) {
        $dname = $_GET["dname"];
    }

    session_start();
    if (isset($_GET["action"])) {
        $dname = $_GET["dname"];
        $pname = "SELECT * FROM farmer_product WHERE pname='$dname'";
        $sql = mysqli_query($con, $pname);
        $num_count = mysqli_num_rows($sql);
        if ($num_count) {
            $pass = mysqli_fetch_assoc($sql);
            $sp = $pass["pcompany"];
            $price = $pass["pprice"]; // Assuming you have a price field in your product table
        }
    }
    ?>

    <div class="container">
        <div class="panel panel-success">
            
            <div class="panel-heading">
            <div style="display: flex; justify-content: space-between;">
        <button onclick="goBack()" class="btn btn-default">
    ⬅️ Back
</button>
        </div>
                <h2>Order Product</h2>
            </div>
            <div class="panel-body">
                <form id="orderForm" action="saveorder.php" method="POST" role="form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="pname">Product Name</label>
                        <input type="text" class="form-control" id="pname" name="pname" readonly="readonly"
                            value="<?php echo $dname; ?>" placeholder="Input field" required="required">
                    </div>
                    <div class="form-group">
                        <label for="sname">Shop Name</label>
                        <input type="text" class="form-control" id="sname" name="sname" readonly="readonly"
                            value="<?php echo $sp; ?>" placeholder="Input field" required="required">
                    </div>
                    <div class=" form-group">
                        <label for="price">Price (INR)</label>
                        <input type="text" class="form-control" id="price" name="price" readonly="readonly"
                            value="<?php echo $price; ?>" placeholder="Input field" required="required">
                    </div>

                    <div class=" form-group">
                        <label for="fname">Full Name</label>
                        <input type="text" class="form-control" id="fname" name="fname" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="num">Contact Number</label>
                        <input type="text" class="form-control" id="num" name="num" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="state">State</label>
                        <input type="text" class="form-control" id="state" name="state" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="dis">District</label>
                        <input type="text" class="form-control" id="dis" name="dis" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="sdis">Sub District</label>
                        <input type="text" class="form-control" id="sdis" name="sdis" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="area">Area</label>
                        <input type="text" class="form-control" id="area" name="area" placeholder="Input field"
                            required="required">
                    </div>
                    <div class=" form-group">
                        <label for="pcode">PIN Code</label>
                        <input type="text" class="form-control" id="pcode" name="pcode" placeholder="Input field"
                            required="required">
                    </div>

                    <label for="pm">Payment Method</label>
                    <select name="pm" id="pm" class="form-control" required="required">
                        <option value="Credit Card">Credit Card</option>
                        <option value="Debit Card">Debit Card</option>
                        <option value="UPI">UPI</option>
                        <option value="CASH ON DELIVERY">CASH ON DELIVERY</option>
                    </select><br>

                    <button type="button" class="btn btn-primary" id="payButton">Proceed to Pay</button>
                </form>

                <!-- Alert for displaying errors -->
                <div id="errorAlert" class="alert alert-danger" style="display: none;"></div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- Bootstrap JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- Razorpay Checkout -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
    function goBack() {
        if (document.referrer) {
            window.history.back(); // Go to the previous page
        } else {
            window.location.href = 'index.php'; // Redirect to a default page if no referrer is available
        }
    }


        document.getElementById('payButton').onclick = function (e) {
            const price = document.getElementById('price').value * 100; // Convert to paise
            const options = {
                key: 'rzp_test_Qpa8xHOyeBMrTf', // Replace with your Razorpay Key ID
                amount: price, // Amount in paise
                currency: 'INR',
                name: 'Your Company Name',
                description: 'Payment for <?php echo $dname; ?>',
                image: 'https://your-logo-url.com/logo.png', // Add your logo URL
                handler: function (response) {
                    alert('Payment successful! Payment ID: ' + response.razorpay_payment_id);
                    // Submit the form after successful payment
                    document.getElementById('orderForm').submit();
                },
                prefill: {
                    name: document.getElementById('fname').value,
                    contact: document.getElementById('num').value,
                },
                theme: {
                    color: '#43a047'
                }
            };

            const rzp = new Razorpay(options);

            // Handle payment modal close
            rzp.on('payment.failed', function (response) {
                document.getElementById('errorAlert').innerHTML = `
                <strong>Payment Failed!</strong> Error: ${response.error.description}.
            `;
                document.getElementById('errorAlert').style.display = 'block';
            });

            rzp.open();
            e.preventDefault();
        };
    </script>
</body>

</html>