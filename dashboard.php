<?php
if ($role == 'worker') {

    // If jobs table exists
  $jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs WHERE status='open'"));
echo "<p>Total Open Jobs: <strong>{$jobs['total']}</strong></p>";

    if (mysqli_num_rows($jobs) > 0) {
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs"));
        echo "<p>Total Available Jobs: <strong>{$data['total']}</strong></p>";
    } else {
        echo "<p>No jobs available yet.</p>";
    }

} elseif ($role == 'advocate' || $role == 'admin') {

    $workers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM workers"));
    echo "<p>Total Workers: <strong>{$workers['total']}</strong></p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .sidebar { height: 100%; width: 250px; position: fixed; background: #2c3e50; padding-top: 20px; }
        .sidebar a { display: block; color: white; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover { background: #1abc9c; }
        .content { margin-left: 260px; padding: 20px; }
        .header { background: #34495e; color: white; padding: 15px; margin-left: 260px; }
        .card { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; box-shadow: 0 0 5px gray; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3 style="color: white; text-align: center;">Menu</h3>
        <a href="dashboard.php">Dashboard</a>
        <?php if ($role == 'worker') { ?>
            <a href="workers.php">My Profile</a>
            <a href="migrantants.php">Browse Jobs</a>
        <?php } elseif ($role == 'employer') { ?>
            <a href="migrantants.php">My Job Posts</a>
            <a href="workers.php">Find Workers</a>
        <?php } ?>
        <a href="about.php">About</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="header">
        <h2>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $role; ?>)</h2>
    </div>
    <div class="content">
        <div class="card">
            <h3>Dashboard Overview</h3>
            <p>Manage your activities here.</p>
            <?php
            if ($role == 'worker') {
                $jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM migrant_ants WHERE status='open'"));
                echo "<p>Total Open Jobs: <strong>{$jobs['total']}</strong></p>";
            } elseif ($role == 'employer') {
                $myjobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM migrant_ants WHERE employer_id=$user_id"));
                echo "<p>Your Job Posts: <strong>{$myjobs['total']}</strong></p>";
            }
            ?>
        </div>
    </div>
</body>
</html>