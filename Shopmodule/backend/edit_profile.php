<?php
require 'backend/dbcon.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'farmer') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$query = "SELECT * FROM farmer WHERE email='$username'";
$result = mysqli_query($con, $query);
$farmer = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle form submission to update profile
    $fname = $_POST['fname'];
    $phonno = $_POST['phonno'];
    $countryname = $_POST['countryname'];
    $state = $_POST['state'];
    $districtname = $_POST['districtname'];
    $area = $_POST['area'];
    $pincode = $_POST['pincode'];

    $update_query = "UPDATE farmer SET 
                     fname='$fname', 
                     phonno='$phonno', 
                     countryname='$countryname', 
                     state='$state', 
                     districtname='$districtname', 
                     area='$area', 
                     pincode='$pincode' 
                     WHERE email='$username'";
    if (mysqli_query($con, $update_query)) {
        echo "<script>alert('Profile updated successfully!');</script>";
        header("Location: profile.php");
    } else {
        echo "<script>alert('Error updating profile.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            max-width: 500px;
            margin: auto;
            margin-top: 50px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">

            <button onclick="goBack()" class="btn btn-primary">
                back
            </button>

            <h2 class="text-center mb-4">Edit Profile</h2>
            <form method="POST">
                <div class="mb-3">
                    <label for="fname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fname" name="fname"
                        value="<?php echo $farmer['fname']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="phonno" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phonno" name="phonno"
                        value="<?php echo $farmer['phonno']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="countryname" class="form-label">Country</label>
                    <input type="text" class="form-control" id="countryname" name="countryname"
                        value="<?php echo $farmer['countryname']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="state" class="form-label">State</label>
                    <input type="text" class="form-control" id="state" name="state"
                        value="<?php echo $farmer['state']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="districtname" class="form-label">District</label>
                    <input type="text" class="form-control" id="districtname" name="districtname"
                        value="<?php echo $farmer['districtname']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="area" class="form-label">Area</label>
                    <input type="text" class="form-control" id="area" name="area" value="<?php echo $farmer['area']; ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="pincode" class="form-label">Pincode</label>
                    <input type="text" class="form-control" id="pincode" name="pincode"
                        value="<?php echo $farmer['pincode']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</body>
<script>
    function goBack() {
        window.history.back();
    }
</script>

</html>