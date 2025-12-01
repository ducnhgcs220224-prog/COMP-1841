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

        $checkQ = getQuestion($pdo, $_POST['questionid']);
        if ($checkQ['authorid'] != $_SESSION['user_id']) {
            die("Access Denied");
        }


        $imageName = $_POST['currentimage'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];
            if (in_array($_FILES['image']['type'], $allowedTypes)) {
                $imageName = $_FILES['image']['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $imageName);
            }
        }


        updateQuestion($pdo, $_POST['questionid'], $_POST['questiontext'], $_SESSION['user_id'], $_POST['categories'], $imageName);
        header('Location: index.php');

    } else {

        $question = getQuestion($pdo, $_GET['id']);
        

        if ($question['authorid'] != $_SESSION['user_id']) {
            die("Access Denied: You can only edit your own posts.");
        }

        $title = 'Edit My Question';
        $categories = allCategories($pdo);

        ob_start();
        include 'templates/public_editquestion.html.php';
        $output = ob_get_clean();
    }
} catch (Exception $e) {
    $title = 'Error';
    $output = $e->getMessage();
}

include 'templates/layout.html.php';
?>