<?php
session_start();
require_once('dbconnect.php');

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// ✅ FIX: convert session to ObjectId
$userId = new MongoDB\BSON\ObjectId($_SESSION['user']);

$userData = $db->users->findOne([
    '_id' => $userId
]);

// followers = people who follow YOU
$followers_count = $db->following->countDocuments([
    'user' => $userId
]);

// following = people YOU follow
$following_count = $db->following->countDocuments([
    'follower' => $userId
]);

// tweets count
$tweets_count = $db->tweets->countDocuments([
    'authorId' => $userId
]);

if (!$userData) {
    echo "User not found";
    exit();
}

function get_recent_tweets($db){
    $result = $db->following->find([
        'follower' => $_SESSION['user']
    ]);

    $result = iterator_to_array($result);

    $user_following = [];

    foreach($result as $entry){
        $user_following[] = $entry['user'];
    }

    // include your own tweets
    $user_following[] = $_SESSION['user'];

    $result = $db->tweets->find([
        'authorId' => ['$in' => $user_following]
    ]);

    $recent_tweets = iterator_to_array($result);

    return $recent_tweets;
}
?>

<html>
<head>
    <title>Twitter Clone</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div class="container mt-4">

    <!-- 🔷 Stats -->
    <div class="row text-center mb-4">
        <div class="col">
            <div class="card p-3 shadow-sm">
                <h6>Followers</h6>
                <h4><?php echo $followers_count; ?></h4>
            </div>
        </div>
        <div class="col">
            <div class="card p-3 shadow-sm">
                <h6>Following</h6>
                <h4><?php echo $following_count; ?></h4>
            </div>
        </div>
        <div class="col">
            <div class="card p-3 shadow-sm">
                <h6>Tweets</h6>
                <h4><?php echo $tweets_count; ?></h4>
            </div>
        </div>
    </div>

    <!-- 🔷 Tweet Box -->
    <div class="card p-3 mb-4 shadow-sm">
        <form method="post" action="create_tweet.php">
            <textarea name="body" class="form-control mb-2" placeholder="What's happening?"></textarea>
            <button class="btn btn-primary">Tweet</button>
        </form>
    </div>

    <!-- 🔷 Timeline -->
    <?php
    $tweets = get_recent_tweets($db);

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
