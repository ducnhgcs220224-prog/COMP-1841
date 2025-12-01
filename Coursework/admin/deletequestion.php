<?php require "login/Check.php"; ?>
<?php
try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DataBaseFunction.php';

    deleteQuestion($pdo, $_POST['id']);

    header('Location: question.php');

} catch(PDOException $e) {
    $title = 'An error occurred.';
    $output = 'Unable to delete question: ' . $e->getMessage();
    
    include '../templates/admin_layout.html.php';
}
?>