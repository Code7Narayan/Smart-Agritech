<?php
require '../../backend/dbcon.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'farmer') {
  echo "<script>alert('Please log in first.');</script>";
  $extra = "login.php";
  $host = $_SERVER['HTTP_HOST'];
  $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
  echo "<script>window.location.href = 'http://$host$uri/$extra';</script>";
  exit();
}

$username = $_SESSION['username'];

// Fetch farmer details from the database
$query = "SELECT * FROM farmer WHERE email='$username'";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
  $farmer = mysqli_fetch_assoc($result);
} else {
  echo "<script>alert('Farmer details not found.');</script>";
  $extra = "login.php";
  $host = $_SERVER['HTTP_HOST'];
  $uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
  echo "<script>window.location.href = 'http://$host$uri/$extra';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmer Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      background: linear-gradient(to right, rgb(1, 16, 22), #2575fc);
      color: #fff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      font-family: 'Arial', sans-serif;
    }

    .profile-section {
      background: #fff;
      color: #333;
      padding: 30px;
      border-radius: 15px;
      width: 100%;
      max-width: 800px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-section:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
    }

    .profile-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .profile-header h2 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2575fc;
    }

    .profile-header p {
      font-size: 1.2rem;
      color: #666;
    }

    .profile-avatar {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 5px solid #2575fc;
      margin: 0 auto 20px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .profile-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .profile-details {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .profile-details .detail {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-details .detail:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .profile-details .detail h3 {
      font-size: 1.1rem;
      font-weight: 600;
      color: #2575fc;
      margin-bottom: 10px;
    }

    .profile-details .detail p {
      font-size: 1rem;
      color: #555;
      margin: 0;
    }

    .btn-back {
      background-color: #2575fc;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn-back:hover {
      background-color: #1a5bbf;
    }

    .btn-logout {
      background-color: #ff4d4d;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn-logout:hover {
      background-color: #e60000;
    }

    .btn-edit {
      background-color: #28a745;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn-edit:hover {
      background-color: #218838;
    }

    .social-links {
      margin-top: 30px;
      text-align: center;
    }

    .social-links a {
      display: inline-block;
      margin: 0 10px;
      color: #2575fc;
      font-size: 1.5rem;
      transition: color 0.3s ease;
    }

    .social-links a:hover {
      color: #1a5bbf;
    }
  </style>
</head>

<body>
  <div class="profile-section">
    <div class="profile-header">
      <div class="profile-avatar">
        <img src="../../farmerlogo.jpg" alt="Profile Avatar">
      </div>
      <h2><?php echo htmlspecialchars($farmer['fname']); ?></h2>
      <p>Welcome to your profile!</p>
    </div>
    <div class="profile-details">
      <div class="detail">
        <h3>Full Name</h3>
        <p><?php echo htmlspecialchars($farmer['fname']); ?></p>
      </div>
      <div class="detail">
        <h3>Email</h3>
        <p><?php echo htmlspecialchars($farmer['email']); ?></p>
      </div>
      <div class="detail">
        <h3>Phone</h3>
        <p><?php echo htmlspecialchars($farmer['phonno']); ?></p>
      </div>
      <div class="detail">
        <h3>Country</h3>
        <p><?php echo htmlspecialchars($farmer['countryname']); ?></p>
      </div>
      <div class="detail">
        <h3>State</h3>
        <p><?php echo htmlspecialchars($farmer['state']); ?></p>
      </div>
      <div class="detail">
        <h3>District</h3>
        <p><?php echo htmlspecialchars($farmer['districtname']); ?></p>
      </div>
      <div class="detail">
        <h3>Area</h3>
        <p><?php echo htmlspecialchars($farmer['area']); ?></p>
      </div>
      <div class="detail">
        <h3>Pincode</h3>
        <p><?php echo htmlspecialchars($farmer['pincode']); ?></p>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="javascript:history.back()" class="btn btn-back me-2">Back</a>
      <a href="edit_profile.php" class="btn btn-edit me-2">Edit Profile</a>
      <form method="post" action="backend/logout.php" class="d-inline">
        <button type="submit" class="btn btn-logout">Logout</button>
      </form>
    </div>
  </div>
</body>

</html>