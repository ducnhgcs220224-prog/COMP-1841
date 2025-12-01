<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    if (isset($_POST['categoryName'])) {
        insertCategory($pdo, $_POST['categoryName']);
        header('Location: categories.php');
    } else {
        $title = 'Add New Module';
        ob_start();
        include '../templates/addcategory.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>