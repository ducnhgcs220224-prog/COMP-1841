<?php
require "login/Check.php"; 
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    if (isset($_POST['name'])) {

        insertUser($pdo, $_POST['name'], $_POST['email'], $_POST['password']);
        

        header('Location: authors.php');
    } else {
        $title = 'Add New User';

        ob_start();

        include '../templates/addauthor.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>