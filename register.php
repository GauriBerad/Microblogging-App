<?php
// Start session
session_start();

// Database connection
require_once('dbconnect.php');

// If already logged in → go to home
if (isset($_SESSION['user'])) {
    header('Location: home.php');
    exit();
}

$message = "";

// When form is submitted
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // check if username already exists
    $existing = $db->users->findOne([
        'username' => $username
    ]);

    if ($existing) {
        $message = "Username already exists";
    } else {
        $db->users->insertOne([
            'username' => $username,
            'password' => $password
        ]);

        $message = "Account created successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Twitter Clone - Register</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 shadow" style="width: 350px;">
        <h3 class="text-center mb-3">Register</h3>

        <?php if ($message) { ?>
            <div class="alert alert-info">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="post">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-success w-100">Register</button>
        </form>

        <p class="text-center mt-3">
            Already have an account? <a href="index.php">Login</a>
        </p>
    </div>

</div>

</body>
</html>