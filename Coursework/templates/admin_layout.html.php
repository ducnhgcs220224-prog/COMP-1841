<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../questions.css">
</head>
<body>
    <header id="admin">
        <h1>Internet Questions Database Admin Area</h1>
        <p>Manage questions, Users and Modules</p>
    </header>

    <nav>
        <ul>
            <li><a href="question.php">Questions</a></li>
            <li><a href="authors.php">Users</a></li>
            <li><a href="categories.php">Modules</a></li>
            
            <li><a href="messages.php">Messages</a></li>
            
            <li><a href="login/Logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <?=$output?>
    </main>
    <footer>
        &copy; IJDB 2025
    </footer>
</body>
</html>