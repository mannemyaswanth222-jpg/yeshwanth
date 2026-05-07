<?php include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Workers</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .worker-card { background: white; padding: 15px; margin: 10px; border-radius: 5px; box-shadow: 0 0 5px gray; }
    </style>
</head>
<body>
    <h2>Workers List</h2>
    <a href="dashboard.php">Back to Dashboard</a>
    <?php
    $query = "SELECT u.fullname, u.email, w.skill, w.experience, w.phone, w.address 
              FROM workers w JOIN users u ON w.user_id = u.id WHERE w.available = 1";
    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='worker-card'>";
        echo "<h3>{$row['fullname']}</h3>";
        echo "<p>Skill: {$row['skill']} | Experience: {$row['experience']} years</p>";
        echo "<p>Phone: {$row['phone']} | Address: {$row['address']}</p>";
        echo "</div>";
    }
    ?>
</body>
</html>