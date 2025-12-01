<?php require "login/Check.php"; ?>
<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    $title = 'Messages';
    

    $messages = allMessages($pdo);

    ob_start();
    include '../templates/messages.html.php';
    $output = ob_get_clean();

} catch(PDOException $e) {
    $title = 'An error occurred.';
    $output = 'Database error: ' . $e->getMessage();
}


include '../templates/admin_layout.html.php';
?>