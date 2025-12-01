<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

$error = '';

if (isset($_POST['email'])) {
    $user = getUserByEmail($pdo, $_POST['email']);


    if ($user && password_verify($_POST['password'], $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        

        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid email or password';
    }
}


include 'templates/login_public.html.php';
?>