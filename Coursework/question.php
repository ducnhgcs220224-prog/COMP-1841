<?php

session_start();

include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

try {

    $questions = allQuestions($pdo);
    $title = 'Questions List';
    $totalQuestions = totalQuestions($pdo);

    ob_start();

    include 'templates/public_questions.html.php';
    $output = ob_get_clean();

} catch(PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}


include 'templates/layout.html.php';
?>