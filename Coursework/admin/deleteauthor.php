<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {

    deleteUser($pdo, $_POST['id']);
    

    header('Location: authors.php');

} catch (PDOException $e) {

    $title = 'Error';
    $output = 'Cannot delete this user because they have posted questions.';
    

    include '../templates/admin_layout.html.php';
}
?>