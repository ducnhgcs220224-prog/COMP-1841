<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    if (isset($_POST['categoryName'])) {
        updateCategory($pdo, $_POST['id'], $_POST['categoryName']);
        header('Location: categories.php');
    } else {
        $category = getCategory($pdo, $_GET['id']);
        $title = 'Edit Module';

        ob_start();
        include '../templates/editcategory.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>