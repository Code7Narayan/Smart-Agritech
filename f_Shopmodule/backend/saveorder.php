<?php
require "dbcon.php"; // Include DB connection
session_start(); // Start session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pname = $_POST['pname'];
    $sname = $_POST['sname'];
    $price = $_POST['price'];
    $fname = $_POST['fname'];
    $num = $_POST['num'];
    $state = $_POST['state'];
    $dis = $_POST['dis'];
    $sdis = $_POST['sdis'];
    $area = $_POST['area'];
    $pcode = $_POST['pcode'];
    $pm = $_POST['pm'];

    // Store phone number in session to track user's orders
    $_SESSION['num'] = $num;

    // Insert order into database
    $query = "INSERT INTO f_orders (pname, sname, price, fname, num, state, district, sub_district, area, pincode, payment_method, payment_status) 
              VALUES ('$pname', '$sname', '$price', '$fname', '$num', '$state', '$dis', '$sdis', '$area', '$pcode', '$pm', 'Pending')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Order Submitted! Redirecting to My Orders...'); window.location.href='myorder.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>