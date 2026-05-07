<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Migrant Workers System</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background: #f4f4f4; }
        .header { background: #2c3e50; color: white; padding: 15px; text-align: center; }
        .nav { background: #34495e; overflow: hidden; }
        .nav a { float: left; padding: 14px 20px; color: white; text-decoration: none; }
        .nav a:hover { background: #1abc9c; }
        .container { padding: 20px; text-align: center; }
        .hero { background: #ecf0f1; padding: 50px; margin: 20px; }
        .btn { background: #1abc9c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Migrant Workers Management System</h1>
    </div>
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="workers.php">Workers</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
    <div class="container">
        <div class="hero">
            <h2>Connecting Migrant Workers with Opportunities</h2>
            <p>Find jobs or hire workers easily and securely.</p>
            <a href="register.php" class="btn">Get Started</a>
        </div>
    </div>
</body>
</html>