<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Authentication</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .welcome {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f7f7f7;
            border-radius: 5px;
        }
        .welcome h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .btn-logout {
            display: inline-block;
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-logout:hover {
            background: #c82333;
        }
        .logout-container {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Dashboard</h2>
        
        <div class="welcome">
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
            <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
            <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
        </div>
        
        <div class="logout-container">
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>