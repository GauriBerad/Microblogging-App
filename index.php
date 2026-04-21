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

$error = "";

// When form is submitted
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = trim($_POST['username']);
$password = trim($_POST['password']);

    $result = $db->users->findOne([
        'username' => $username,
        'password' => $password
    ]);

    if (!$result) {
        $error = "Invalid username or password";
    } else {
        $_SESSION['user'] = (string)$result['_id'];
        header('Location: home.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Twitter Clone - Login</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 shadow" style="width: 350px;">
        <h3 class="text-center mb-3">Login</h3>

        <?php if ($error) { ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="post">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center mt-3">
            No account? <a href="register.php">Register</a>
        </p>
    </div>

</div>

</body>
</html>