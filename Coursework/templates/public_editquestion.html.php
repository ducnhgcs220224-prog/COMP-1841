<h2>Edit My Question</h2>

<form action="" method="post" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px;">
    
    <input type="hidden" name="questionid" value="<?=$question['id']?>">
    
    <label for="questiontext" style="font-weight: bold;">Question:</label>
    <textarea name="questiontext" id="questiontext" rows="5" style="width:100%; margin-bottom:15px; padding:10px;"><?=$question['questiontext']?></textarea>
    
    <label for="categories" style="font-weight: bold;">Module:</label>
    <select name="categories" id="categories" style="width:100%; margin-bottom:15px; padding:8px;">
        <?php foreach($categories as $category): ?>
            <option value="<?=$category['id']?>" <?php if ($category['id'] == $question['categoryid']) echo 'selected'; ?>>
                <?=$category['categoryName']?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <label>Current Image:</label><br>
    <?php if (!empty($question['image'])): ?>
        <img src="images/<?=$question['image']?>" style="max-width: 100px; margin-bottom: 10px;">
    <?php else: ?>
        <p>No image</p>
    <?php endif; ?>
    <input type="hidden" name="currentimage" value="<?=$question['image']?>">
    
    <br>
    <label for="image">Change Image (Optional):</label>
    <input type="file" name="image" id="image" accept="image/*">
    
    <br><br>
    <input type="submit" name="submit" value="Save Changes">
</form>