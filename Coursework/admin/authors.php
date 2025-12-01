<?php
require "login/Check.php"; 
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {

    $authors = allAuthors($pdo);
    
    $title = 'Manage Users';

    ob_start();
    include '../templates/authors.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>