<?php
session_start();
require_once('dbconnect.php');

// ✅ Check login
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

// ✅ Check ID in URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: home.php');
    exit();
}

$user_id = $_GET['id'];

// ✅ Validate ObjectId
try {
    $userObjId = new MongoDB\BSON\ObjectId($user_id);
} catch (Exception $e) {
    header('Location: home.php');
    exit();
}

// ✅ Check if own profile
$isOwnProfile = ((string)$userObjId === (string)$_SESSION['user']);

// ✅ Fetch profile user (IMPORTANT: renamed variable)
$profileUser = $db->users->findOne([
    '_id' => $userObjId
]);

// ✅ If user not found (DO NOT destroy session)
if (!$profileUser) {
    echo "<h3>User not found</h3>";
    exit();
}

// ✅ Stats
$followers_count = $db->following->countDocuments([
    'user' => $userObjId
]);

$following_count = $db->following->countDocuments([
    'follower' => $userObjId
]);

$tweets_count = $db->tweets->countDocuments([
    'authorId' => $userObjId
]);

// ✅ Get tweets
$tweets = $db->tweets->find([
    'authorId' => $userObjId
]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div class="container mt-4">

    <!-- 🔷 Profile Header -->
    <div class="card p-4 mb-4 shadow-sm text-center">

        <h3>
        <?php 
        if ($isOwnProfile) {
            echo "My Profile";
        } else {
            echo $profileUser['username'] . "'s Profile";
        }
        ?>
        </h3>

        <!-- Stats -->
        <div class="d-flex justify-content-center gap-4 mt-3">
            <div>
                <h6>Followers</h6>
                <p><?php echo $followers_count; ?></p>
            </div>
            <div>
                <h6>Following</h6>
                <p><?php echo $following_count; ?></p>
            </div>
            <div>
                <h6>Tweets</h6>
                <p><?php echo $tweets_count; ?></p>
            </div>
        </div>

    </div>

    <!-- 🔷 Tweets -->
    <h5 class="mb-3">Tweets</h5>

    <?php
    if ($tweets_count == 0) {
        echo "<p class='text-muted'>No tweets yet</p>";
    }

    foreach ($tweets as $tweet) {
    ?>
        <div class="card mb-3 p-3 shadow-sm">
            <h6 class="mb-1"><?php echo $tweet['authorName']; ?></h6>
            <p class="mb-1"><?php echo $tweet['body']; ?></p>
            <small class="text-muted"><?php echo $tweet['created']; ?></small>
        </div>
    <?php } ?>

</div>

</body>
</html>