<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

try {

    $question = getQuestion($pdo, $_POST['id']);
    

    if ($question['authorid'] != $_SESSION['user_id']) {
        die("Access Denied: You do not have permission to delete this post.");
    }


    deleteQuestion($pdo, $_POST['id']);
    
    header('Location: index.php');

} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>