<?php include 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Handle job posting
if ($role == 'employer' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_job'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = $_POST['salary'];
    
    $query = "INSERT INTO migrant_ants (employer_id, job_title, description, location, salary) 
              VALUES ($user_id, '$title', '$desc', '$location', $salary)";
    mysqli_query($conn, $query);
    echo "<p style='color:green'>Job posted successfully!</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Migrant Ants - Jobs</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .job-card { background: white; padding: 15px; margin: 10px; border-radius: 5px; }
        .form-group { margin: 10px 0; }
        input, textarea { width: 100%; padding: 8px; }
        button { background: #1abc9c; color: white; padding: 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Migrant Jobs / Opportunities</h2>
    <a href="dashboard.php">Back to Dashboard</a>
    
    <?php if ($role == 'employer') { ?>
        <div style="background: #ecf0f1; padding: 20px; margin: 20px 0;">
            <h3>Post a New Job</h3>
            <form method="POST">
                <div class="form-group"><input type="text" name="title" placeholder="Job Title" required></div>
                <div class="form-group"><textarea name="description" placeholder="Description" rows="3" required></textarea></div>
                <div class="form-group"><input type="text" name="location" placeholder="Location" required></div>
                <div class="form-group"><input type="number" name="salary" placeholder="Salary (₹)" required></div>
                <button type="submit" name="post_job">Post Job</button>
            </form>
        </div>
    <?php } ?>
    
    <h3>Available Jobs</h3>
    <?php
    $jobs = mysqli_query($conn, "SELECT ma.*, u.fullname FROM migrant_ants ma JOIN users u ON ma.employer_id = u.id WHERE ma.status='open' ORDER BY ma.created_at DESC");
    while ($job = mysqli_fetch_assoc($jobs)) {
        echo "<div class='job-card'>";
        echo "<h3>{$job['job_title']}</h3>";
        echo "<p>{$job['description']}</p>";
        echo "<p>📍 {$job['location']} | 💰 ₹{$job['salary']} | Posted by: {$job['fullname']}</p>";
        if ($role == 'worker') {
            echo "<a href='#' style='background:#1abc9c; color:white; padding:5px 10px; text-decoration:none;'>Apply Now</a>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>