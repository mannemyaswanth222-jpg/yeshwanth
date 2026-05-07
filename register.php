<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .register-form { width: 400px; margin: 50px auto; background: white; padding: 20px; border-radius: 5px; }
        input, select, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background: #1abc9c; color: white; border: none; }
        .success { color: green; text-align: center; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="register-form">
        <h2>Register</h2>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // ✅ secure hashing
            $role = $_POST['role'];

            // Check if email already exists
            $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            
            if (mysqli_num_rows($check) > 0) {
                echo "<p class='error'>Email already exists!</p>";
            } else {

                // ✅ Correct column names
                $query = "INSERT INTO users (name, email, password_hash, role) 
                          VALUES ('$fullname', '$email', '$password', '$role')";

                if (mysqli_query($conn, $query)) {

                    $user_id = mysqli_insert_id($conn);

                    // If worker, insert into workers table
                    if ($role == 'worker') {
    mysqli_query($conn, "INSERT INTO workers (registered_by) VALUES ($user_id)");
}
                    echo "<p class='success'>Registration successful! <a href='login.php'>Login here</a></p>";

                } else {
                    echo "<p class='error'>Registration failed: " . mysqli_error($conn) . "</p>";
                }
            }
        }
        ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <!-- ✅ Fixed role values -->
            <select name="role" required>
                <option value="worker">Worker</option>
                <option value="advocate">Advocate</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>