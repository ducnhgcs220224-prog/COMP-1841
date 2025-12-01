<?php 

$ActualPassword = "123456";


if ($_POST["password"] == $ActualPassword) {
    session_start();
    $_SESSION["Authorised"] = "Y";
    

    header("Location: ../question.php"); 
} else {
    header("Location: Wrongpassword.php");
} 

?>