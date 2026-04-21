<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('dbconnect.php');

$userData = null;

if (isset($_SESSION['user'])) {

    $userId = $_SESSION['user'];

    if (!($userId instanceof MongoDB\BSON\ObjectId)) {
        $userId = new MongoDB\BSON\ObjectId($userId);
    }

    $userData = $db->users->findOne([
        '_id' => $userId
    ]);
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="home.php">Twitter Clone</a>

    <div class="ms-auto d-flex align-items-center gap-2">

        <span class="text-light me-3">
            <?php echo $userData ? $userData['username'] : 'Guest'; ?>
        </span>

        <a href="home.php" class="btn btn-outline-light btn-sm">Home</a>

        <a href="profile.php?id=<?php echo (string)$_SESSION['user']; ?>" 
           class="btn btn-outline-light btn-sm">
           Profile
        </a>

        <a href="userlist.php" class="btn btn-outline-light btn-sm">
            Users
        </a>

        <a href="logout.php" class="btn btn-danger btn-sm">
            Logout
        </a>

    </div>
</nav>