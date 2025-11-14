<?php
require "dbcon.php";

if(isset($_POST["save"])) {
    $name = $_POST["lname"];
    $number = $_POST["number"];
    $work = $_POST["lwork"];
    $address = $_POST["laddress"];
    $pass = $_POST["txtpass"]; 
    $id = $_POST["txtid"]; 
    $utype = "labour"; 

    $files = $_FILES["file"];
    $filename = $files["name"];
    $filetemp = $files["tmp_name"];

    $fileext = explode('.', $filename);
    $filecheck = strtolower(end($fileext));
    $fileextstored = array("png", "jpeg", "jpg", "pdf");

    if(in_array($filecheck, $fileextstored)) {
        $destinationfile = '../labour/' . $filename;
        if(move_uploaded_file($filetemp, $destinationfile)) {
            echo "<script>console.log('File uploaded successfully.');</script>";
        } else {
            echo "<script>alert('File upload failed. Check folder permissions.');</script>";
            exit();
        }

        // Insert into L_labour table
        $sql1 = "INSERT INTO L_labour (name, work, address, limg, number) 
                 VALUES ('$name', '$work', '$address', '$filename', '$number')";
        
        if(mysqli_query($con, $sql1)) {
            
        } else {
            echo "<script>alert('Labour Insert Error: " . mysqli_error($con) . "');</script>";
            exit();
        }

        // Insert into login table
        $sql2 = "INSERT INTO login (user_name, password, usertype) 
                 VALUES ('$id', '$pass', '$utype')";
        
        if(mysqli_query($con, $sql2)) {
            echo "<script>alert('Login Credentials Created Successfully');</script>";
        } else {
            echo "<script>alert('Login Insert Error: " . mysqli_error($con) . "');</script>";
            exit();
        }

        // Redirect to login page
        $extra = "../login.php";
        echo "<script>window.location.href='$extra';</script>";
    } else {
        echo "<script>alert('Invalid File Type');</script>";
    }

    mysqli_close($con);
}
?>
