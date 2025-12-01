<h2>Manage Questions</h2>

<div style="margin-bottom: 20px;">
    <a href="addquestion.php" class="btn" style="text-decoration: none; display: inline-block; background: #712147; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">Add New Question</a>
</div>

<p><?=$totalQuestions?> questions have been submitted to the Internet Question Database.</p>

<?php foreach ($questions as $question): ?>
    <blockquote class="question-item">
        <div class="question-content">
            
            <?php if (!empty($question['image'])): ?>
                <img src="../images/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>" alt="Question Image" class="question-image">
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
        
        <div style="margin-top: 10px; border-top: 1px dashed #ccc; padding-top: 10px;">
            
            <a href="editquestion.php?id=<?=$question['id']?>" style="margin-right: 15px; color: #712147; font-weight: bold; text-decoration: none;">
                Edit
            </a>

            <form action="deletequestion.php" method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?=htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8')?>">
                <input type="submit" value="Delete" onclick="return confirm('Are you sure you want to delete this question?');">
            </form>
        </div>

    </blockquote>
<?php endforeach; ?>