<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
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
            font-family: 'Inter', sans-serif;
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
        .login-container input[type="text"],
        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: 100%; padding: 12px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box;
        }
        .login-container input[type="submit"] {
            width: 100%; margin-top: 10px;
            background-color: #712147; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold;
        }
        .login-container input[type="submit"]:hover { background-color: #be5ba2; }
        .error-msg { color: #d8000c; background-color: #ffd2d2; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        
        /* Style cho nút Admin */
        .admin-link {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .btn-admin {
            display: inline-block;
            text-decoration: none;
            color: #555;
            border: 1px solid #ccc;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        .btn-admin:hover {
            background-color: #333;
            color: white;
            border-color: #333;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <h2>Student Login</h2>
        
        <?php if(!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <input type="email" name="email" required placeholder="Enter your email">
            <input type="password" name="password" required placeholder="Enter your password">
            <input type="submit" name="submit" value="Log In">
        </form>

        <p style="margin-top: 20px;">
            Don't have an account? <a href="signup.php" style="color: #be5ba2; font-weight:bold;">Sign Up</a>
        </p>
        
        <div class="admin-link">
            <p style="font-size: 0.8rem; color: #888; margin-bottom: 10px;">Are you an Administrator?</p>
            <a href="admin/login/Login.html" class="btn-admin">
                Go to Admin Login &rarr;
            </a>
        </div>
        </div>
</body>
</html>