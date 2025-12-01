<?php
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

$error = '';

try {
    if (isset($_POST['name'])) {

        $existingUser = getUserByEmail($pdo, $_POST['email']);
        
        if ($existingUser) {
            $error = 'This email is already registered.';
        } else {

            insertUser($pdo, $_POST['name'], $_POST['email'], $_POST['password']);

            header('Location: login.php');
            exit();
        }
    } 
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

include 'templates/signup.html.php';
?>