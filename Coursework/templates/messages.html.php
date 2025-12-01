<h2>Messages</h2>

<?php if (empty($messages)): ?>
    <p>No messages found.</p>
<?php else: ?>
    
    <?php foreach ($messages as $message): ?>
        <blockquote class="question-item"> 
            <div class="question-content">
                
                <div class="question-text">
                    
                    <p style="margin: 0 0 5px 0;">
                        <strong>Topic:</strong> <?=htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8')?>
                    </p>

                    <p style="margin: 0 0 5px 0;">
                        <strong>From:</strong> <?=htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8')?> 
                        <strong>on:</strong> <?=htmlspecialchars($message['date_sent'], ENT_QUOTES, 'UTF-8')?>
                    </p>

                    <p style="margin: 0 0 15px 0;">
                        <strong>Email:</strong> 
                        <a href="mailto:<?=htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8')?>" style="color: #be5ba2;">
                            <?=htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8')?>
                        </a>
                    </p>

                    <div style="background: #f9f9f9; padding: 10px; border-radius: 5px; font-style: italic; border: 1px solid #eee;">
                        <?=nl2br(htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8'))?>
                    </div>

                </div> </div>
            
            <form action="delete_message.php" method="post" style="margin-top: 15px;">
                <input type="hidden" name="id" value="<?=htmlspecialchars($message['id'], ENT_QUOTES, 'UTF-8')?>">
                <input type="submit" value="Delete Message" onclick="return confirm('Are you sure you want to delete this message?');">
            </form>
        </blockquote>
    <?php endforeach; ?>

<?php endif; ?>