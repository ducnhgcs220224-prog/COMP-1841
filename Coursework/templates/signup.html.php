<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="questions.css">
    <style>
        body.login-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f4f7f6 0%, #e0e0e0 100%);
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-container h2 { color: #712147; margin-bottom: 1.5rem; }
        .login-container input {
            width: 100%; padding: 12px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box;
        }
        .login-container input[type="submit"] { width: 100%; margin-top: 10px; }
        .error-msg { color: #d8000c; background-color: #ffd2d2; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>

    
</head>
<body class="login-page">
    <div class="login-container">
        <h2>Create Account</h2>

        <?php if(!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <input type="text" name="name" required placeholder="Full Name">
            <input type="email" name="email" required placeholder="Email Address">
            <input type="password" name="password" required placeholder="Choose Password">
            <input type="submit" name="submit" value="Sign Up">
        </form>

        <p style="margin-top: 20px;">
            Already have an account? <a href="login.php" style="color: #be5ba2; font-weight:bold;">Log In</a>
        </p>
    </div>
</body>
</html>