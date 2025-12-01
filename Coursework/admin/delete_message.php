<?php require "login/Check.php"; ?>
<?php
try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DataBaseFunction.php'; 


    deleteMessage($pdo, $_POST['id']); 


    header('Location: messages.php');

} catch(PDOException $e) {
    $title = 'An error occurred.';
    $output = 'Cannot delete message: ' . $e->getMessage();
    
    include '../templates/admin_layout.html.php'; 
}
?>