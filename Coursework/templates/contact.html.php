<h2>Contact Us</h2>

<form action="" method="post">

    <?php if ($isLoggedIn): ?>
        <p><strong>From:</strong> <?=htmlspecialchars($userName, ENT_QUOTES, 'UTF-8')?></p>
        <p>Email: <?=htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8')?></p>
        
        <input type="hidden" name="name" value="<?=htmlspecialchars($userName, ENT_QUOTES, 'UTF-8')?>">
        <input type="hidden" name="email" value="<?=htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8')?>">

    <?php else: ?>
        <label for="name">Your Name:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Your Email:</label><br>
        <input type="email" name="email" id="email" required><br><br>
    <?php endif; ?>


    <label for="subject">Topic:</label><br>
    <input type="text" name="subject" id="subject" required style="width: 100%;"><br><br>

    <label for="message">Message:</label><br>
    <textarea name="message" id="message" rows="5" required style="width: 100%;"></textarea><br><br>

    <input type="submit" name="submit" value="Send Message">

</form>