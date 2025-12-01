<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    deleteCategory($pdo, $_POST['id']);
    header('Location: categories.php');
} catch (PDOException $e) {
    $title = 'Error';
    $output = 'Cannot delete this module because it is being used in questions.';
    include '../templates/admin_layout.html.php';
}
?>