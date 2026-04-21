<?php
session_start();
require_once('dbconnect.php');

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

function get_user_list($db) {
    $result = $db->users->find();
    return iterator_to_array($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Twitter Clone - Users</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div class="container mt-4">

    <h3 class="mb-3">Users</h3>

    <?php
    $user_list = get_user_list($db);

    foreach ($user_list as $user) {

        $currentUser = new MongoDB\BSON\ObjectId($_SESSION['user']);
        $profileUser = $user['_id'];

        // ✅ Check if already following
        $isFollowing = $db->following->findOne([
            'user' => $profileUser,
            'follower' => $currentUser
        ]);
    ?>

        <div class="card p-3 mb-3 shadow-sm d-flex flex-row justify-content-between align-items-center">

            <!-- Username -->
            <div>
                <h6 class="mb-0"><?php echo $user['username']; ?></h6>
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">

                <!-- Profile button -->
                <a href="profile.php?id=<?php echo (string)$user['_id']; ?>" 
                   class="btn btn-sm btn-outline-primary">
                   Profile
                </a>

                <!-- Follow / Following -->
                <?php if ((string)$user['_id'] !== (string)$_SESSION['user']) { ?>

                    <?php if ($isFollowing) { ?>
                        <button class="btn btn-sm btn-secondary" disabled>
                            Following
                        </button>
                    <?php } else { ?>
                        <a href="follow.php?id=<?php echo (string)$user['_id']; ?>" 
                           class="btn btn-sm btn-success">
                           Follow
                        </a>
                    <?php } ?>

                <?php } ?>

            </div>

        </div>

    <?php } ?>

</div>

</body>
</html>