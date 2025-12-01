<div style="text-align: center; padding-top: 80px;">

    <h2 style="color: #712147; font-size: 2.5rem; margin-bottom: 20px;">
        Welcome to Student Forum
    </h2>
    
    <p style="font-size: 1.2rem; color: #555; line-height: 1.6;">
        A place where students can share knowledge, ask questions about coursework, <br>
        and help each other succeed.
    </p>

    <div style="margin-top: 40px;">
        
        <a href="question.php" class="btn" style="margin-right: 15px; text-decoration: none;">
            Browse Questions
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="public_addquestion.php" class="btn" style="background: white; color: #712147; border: 2px solid #712147; text-decoration: none;">
                Ask a Question
            </a>
        <?php else: ?>
            <a href="login.php" class="btn" style="background: white; color: #712147; border: 2px solid #712147; text-decoration: none;">
                Login / Sign Up
            </a>
        <?php endif; ?>

    </div>

</div>