<?php

session_start();


include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

$title = 'Home - Internet Questions Database';


ob_start();


include 'templates/home.html.php';

$output = ob_get_clean();


include 'templates/layout.html.php';
?> 