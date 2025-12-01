<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    if (isset($_POST['name'])) {

        updateUser($pdo, $_POST['id'], $_POST['name'], $_POST['email'], $_POST['password']);
        header('Location: authors.php');
    } else {

        $author = getUser($pdo, $_GET['id']);
        
        $title = 'Edit User';

        ob_start();

        include '../templates/editauthor.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>