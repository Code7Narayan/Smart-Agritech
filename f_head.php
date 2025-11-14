<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f5f7fa;
      background-image: url('crop4.jpg'); /* Add your image path here */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      height: 100vh;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
  
    }
    
    header {
      width: 100%;
      background-color: rgb(160, 82, 178);
      color: #fff;
      padding: 10px 0;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .content {
      margin-top: 80px;
    }
    .login-card {
      background-color: #ffffff;
      border-radius: 15px;
      padding: 40px;
      width: 500px;
      max-width: 800px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }
    .btn-custom {
      background-color: #6a11cb;
      color: #fff;
      border: none;
    }
    .btn-custom:hover {
      background-color: #2575fc;
      color: #fff;
    }
    .form-header {
      font-size: 24px;
      font-weight: bold;
      color: #333;
      text-align: center;
      margin-bottom: 20px;
    }
    .tab-content {
      margin-top: 20px;
    }
    .form-footer {
      text-align: center;
      margin-top: 20px;
    }
    footer {
      margin-top: 40px;
      text-align: center;
      width:100%;
    }
  </style>
</head>
<body>
  
  <header>
    <nav class="bg-green-600 p-2 shadow-lg">
      <div class="container mx-7 flex justify-between items-center">
        <img src="img/logo1.png" alt="Logo" style="width:79px;height:65px;">
        <a href="#" class="text-white text-3xl font-bold">Smart AgriTech</a>
        <div class="hidden md:flex space-x-8 md:space-x-12 text-lg">
          <a href="nav.php" class="text-white hover:text-gray-200">Home</a>
          <a href="login.php" class="text-white hover:text-gray-200">Log In</a>
          <a href="#" class="text-white hover:text-gray-200">Register</a>
        </div>
      </div>
    </nav>
  </header>
      

        
        
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
