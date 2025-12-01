<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

$title = 'Contact Admin';


$isLoggedIn = false;
$userName = '';
$userEmail = '';


if (isset($_SESSION['user_id'])) {
    $user = getUser($pdo, $_SESSION['user_id']);
    if ($user) {
        $isLoggedIn = true;
        $userName = $user['name'];
        $userEmail = $user['email'];
    }
}

try {
    if (isset($_POST['message'])) {

        insertMessage($pdo, $_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message']);

        $title = 'Success';
        ob_start();
        echo '<p>Your message has been sent to the Administrator.</p>';
        include 'templates/contact.html.php'; 
        $output = ob_get_clean();

    } else {

        ob_start();
        include 'templates/contact.html.php';
        $output = ob_get_clean();
    }
} catch (Exception $e) {
    $title = 'Error';
    $output = 'Error sending message: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>