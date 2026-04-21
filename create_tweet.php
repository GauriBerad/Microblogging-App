<?php
session_start();
require_once('dbconnect.php');

// ✅ Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// ✅ Allow only POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['body'])) {
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION['user'];

// ✅ Get logged-in user data
$userData = $db->users->findOne([
    '_id' => $user_id
]);

// ✅ Safety check (important)
if (!$userData) {
    session_destroy();
    header('Location: index.php');
    exit();
}

// ✅ Clean and limit tweet text
$body = trim($_POST['body']);
$body = substr($body, 0, 140);

if (empty($body)) {
    header('Location: home.php');
    exit();
}

// ✅ Current timestamp
$date = date('Y-m-d H:i:s');

// ✅ Insert tweet
$db->tweets->insertOne([
    'authorId' => $user_id,
    'authorName' => $userData['username'],
    'body' => $body,
    'created' => $date
]);

// ✅ Redirect back to home
header('Location: home.php');
exit();
?>