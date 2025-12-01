<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="questionid" value="<?=$question['id']?>">
    
    <label for="questiontext">Edit your question here:</label>
    <textarea name="questiontext" id="questiontext" cols="40" rows="3"><?=$question['questiontext']?></textarea>
    
    <br><br>
    <label for="author">Select an author:</label>
    <select name="author" id="author">
        <option value="">Select an author</option>
        <?php foreach($authors as $author): ?>
            <option value="<?=htmlspecialchars($author['id'], ENT_QUOTES, 'UTF-8')?>"
                <?php if ($author['id'] == $question['authorid']) echo 'selected'; ?> >
                <?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <br><br>
    <label for="categories">Select a category:</label>
    <select name="categories" id="categories">
        <option value="">Select a category</option>
        <?php foreach($categories as $category): ?>
            <option value="<?=htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8')?>"
                <?php if ($category['id'] == $question['categoryid']) echo 'selected'; ?> >
                <?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <br><br>
    <label>Current image:</label>
    <?php if (!empty($question['image'])): ?>
        <img src="../images/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>" alt="Current Image" style="max-width: 100px; display: block; margin-bottom: 10px;">
    <?php else: ?>
        <p>No image</p>
    <?php endif; ?>
    
    <input type="hidden" name="currentimage" value="<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>">
    
    <label for="image">Choose a new image (optional):</label>
    <input type="file" name="image" id="image" accept="image/*">

    <br><br>
    
    <input type="submit" name="submit" value="Save">
</form>