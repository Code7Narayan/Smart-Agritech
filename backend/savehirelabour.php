<?php
require "dbcon.php";

if (isset($_GET["save"])) {
    $dname = $_GET["wn"];
    $daddress = $_GET["nw"];
    $eduction = $_GET["cno"];
    $ddescription = $_GET["wp"];
    $workername = $_GET["now"];

    $sql = "INSERT INTO H_hirelabour(nwork, con, onername, workplace, workername) VALUES ('$dname', '$eduction', '$daddress', '$ddescription', '$workername')";
    mysqli_query($con, $sql);
    
    mysqli_close($con);

    // Alert message and redirection
    echo "<script>
            alert('Hire message sent successfully!');
            window.location.href = '../labourff.php';
          </script>";
} 
elseif (isset($_GET["action"])) {
    $dname = $_GET["dname"];
    $sql = "DELETE FROM doctor WHERE dname='$dname'";
    echo "Record deleted";

    $extra = "agrrecord.php";
    $host = $_SERVER['HTTP_HOST'];
    $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

    echo "<script>open('http://$host$uri/$extra','_self')</script>";
    mysqli_query($con, $sql);
    
    mysqli_close($con);
}
?>
