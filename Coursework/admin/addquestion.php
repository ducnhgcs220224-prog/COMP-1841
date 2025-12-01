<?php require "login/Check.php"; ?>
<?php

include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunction.php';

try {
    if (isset($_POST['questiontext'])) {

        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];
            $fileType = $_FILES['image']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $imageName = $_FILES['image']['name'];

                $uploadPath = '../images/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {

                } else {
                    throw new Exception('Unable to upload image'); 
                }
            } else {
                throw new Exception('Invalid image file type'); 
            }
        }
        

        insertQuestion($pdo, $_POST['questiontext'], $_POST['author'], $_POST['categories'], $imageName);
        

        header('Location: question.php');

    } else {

        $title = 'Add New Question'; 
        $authors = allAuthors($pdo);
        $categories = allCategories($pdo);
        
        ob_start();

        include '../templates/addquestion.html.php';
        $output = ob_get_clean();
    }
} catch (Exception $e) { 
    $title = 'An error has occurred'; 
    $output = 'Error adding question: ' . $e->getMessage(); 
}


include '../templates/admin_layout.html.php';
?>