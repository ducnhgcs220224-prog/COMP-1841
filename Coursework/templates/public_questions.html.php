<div style="margin-bottom: 20px;">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="public_addquestion.php" class="btn" style="text-decoration: none; display: inline-block; background: #712147; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">Add New Question</a>
    <?php else: ?>
        <p><em>Please <a href="login.php" style="color:#be5ba2;">login</a> to post a question.</em></p>
    <?php endif; ?>
</div>

<p><?=$totalQuestions?> questions have been submitted to the Internet Question Database.</p>

<?php foreach ($questions as $question): ?>
    <blockquote class="question-item">
        <div class="question-content">
            
            <?php if (!empty($question['image'])): ?>
                <img src="images/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>" alt="Question Image" class="question-image">
            <?php endif; ?>
            
            <p class="question-text">
                <?=htmlspecialchars($question['questiontext'], ENT_QUOTES,'UTF-8')?>
                <br />
                <strong>Module:</strong> <?=htmlspecialchars($question['categoryName'], ENT_QUOTES, 'UTF-8')?>
                
                (by <a href="mailto:<?=htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8')?>">
                    <?=htmlspecialchars($question['authorName'] ?? 'Unknown', ENT_QUOTES, 'UTF-8')?>
                </a>)
            </p>
        </div>

        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $question['authorid']): ?>
            <div style="margin-top: 10px; border-top: 1px dashed #ccc; padding-top: 10px;">
                
                <a href="public_editquestion.php?id=<?=$question['id']?>" style="margin-right: 15px; color: #712147; font-weight: bold; text-decoration: none;">
                    Edit
                </a>

                <form action="public_deletequestion.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?=$question['id']?>">
                    <input type="submit" value="Delete" onclick="return confirm('Delete your question?');">
                </form>
                
            </div>
        <?php endif; ?>
        
    </blockquote>
<?php endforeach; ?>