<?php
require "dbcon.php";

if (isset($_GET["action"]) && $_GET["action"] == "remove") {
    $dname = trim(mysqli_real_escape_string($con, $_GET["tname"]));

    echo "Trying to delete user: " . htmlspecialchars($dname) . "<br>";

    // Check if the user exists
    $uname = "SELECT * FROM login WHERE user_name='$dname'"; // Use correct column name
    $query = mysqli_query($con, $uname);

    if (!$query) {
        die("Query Failed: " . mysqli_error($con)); // Debugging SQL Errors
    }

    $num_count = mysqli_num_rows($query);

    if ($num_count > 0) {
        $pass = mysqli_fetch_assoc($query);
        $db_pass = $pass['password'];
        $utype = $pass['usertype'];

        echo "Deleting User: $dname <br>";
        echo "Password: $db_pass <br>";
        echo "User Type: $utype <br>";

        // Deleting the record
        $sql1 = "DELETE FROM login WHERE user_name='$dname' AND password='$db_pass' AND usertype='$utype'";
        if (mysqli_query($con, $sql1)) {
            echo "<script>alert('Record deleted successfully!');</script>";
        } else {
            echo "<script>alert('Error deleting record: " . mysqli_error($con) . "');</script>";
        }

        // Redirect to another page
        $extra = "Admin.php";
        $host = $_SERVER['HTTP_HOST'];
        $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
        echo "<script>window.location.href='http://$host$uri/$extra';</script>";
    } else {
        echo "<script>alert('User not found in the database! Check username spelling.');</script>";
    }

    mysqli_close($con);
}
?>
