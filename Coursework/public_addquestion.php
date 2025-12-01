<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

try {
    if (isset($_POST['questiontext'])) {

        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];
            $fileType = $_FILES['image']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $imageName = $_FILES['image']['name'];
                $uploadPath = 'images/' . $imageName;
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
            }
        }
        

        insertQuestion($pdo, $_POST['questiontext'], $_SESSION['user_id'], $_POST['categories'], $imageName);
        
        header('Location: index.php');

    } else {
        $title = 'Post a Question';
        $categories = allCategories($pdo);
        
        ob_start();

        include 'templates/public_addquestion.html.php';
        $output = ob_get_clean();
    }
} catch (Exception $e) { 
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>