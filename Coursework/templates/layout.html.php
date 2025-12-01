<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="questions.css">
</head>
<body>
    <header>
        <h1>Internet Questions Database</h1>
    </header>
    <nav>
        <ul>       
            <li>
                 <span style="color: #712147; font-weight: bold;">
                    Hello, <?=htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8')?>
                </span>
            </li>            
            <li><a href="index.php">Home</a></li>
            <li><a href="question.php">Questions List</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="logout.php">Logout</a></li>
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