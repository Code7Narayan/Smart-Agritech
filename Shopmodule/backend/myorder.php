<?php
require "dbcon.php"; // Include database connection

session_start();

// Ensure the user is logged in
if (!isset($_SESSION['num'])) {
    echo "<script>alert('Please log in to view your orders.'); window.location.href='login.php';</script>";
    exit();
}

// Get the logged-in user's phone number
$user_num = $_SESSION['num'];

// Fetch only the logged-in user's orders
$query = "SELECT * FROM orders WHERE num='$user_num' ORDER BY order_date DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- FontAwesome for icons -->
    <style>
        body {
            background-color: rgb(0, 0, 0);
        }

        .order-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .badge-success {
            background-color: #28a745 !important;
        }

        .badge-warning {
            background-color: #ffc107 !important;
        }

        .no-orders {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .no-orders i {
            font-size: 50px;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div>
        <?php include "head.php"; ?>
    </div>
    <div class="container mt-5">
        <h2 class="text-center mb-4"><i class="fas fa-shopping-cart"></i> My Orders</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive order-table">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Shop</th>
                            <th>Price</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><strong>#<?php echo $row['order_id']; ?></strong></td>
                                <td><?php echo $row['pname']; ?></td>
                                <td><?php echo $row['sname']; ?></td>
                                <td><strong>₹<?php echo $row['price']; ?></strong></td>
                                <td><?php echo $row['payment_method']; ?></td>
                                <td>
                                    <?php if ($row['payment_status'] == 'Successful'): ?>
                                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> Paid</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><i class="fas fa-exclamation-circle"></i> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date("d-M-Y H:i", strtotime($row['order_date'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-orders">
                <i class="fas fa-box-open"></i>
                <h4>No Orders Found</h4>
                <p>Looks like you haven’t placed any orders yet.</p>
                <a href="shop.php" class="btn btn-primary">Shop Now</a>
            </div>
        <?php endif; ?>
    </div>
    <div>
        <?php include "../../footer.php"; ?>
    </div>
</body>

</html>