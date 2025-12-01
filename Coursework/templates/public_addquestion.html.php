<h2>Ask a Question</h2>

<form action="" method="post" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px;">
    
    <label for="questiontext" style="display:block; margin-bottom:5px; font-weight: bold;">Your Question:</label>
    <textarea name="questiontext" id="questiontext" cols="40" rows="5" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
    
    <label for="categories" style="display:block; margin-bottom:5px; font-weight: bold;">Select Module:</label>
    <select name="categories" id="categories" required style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        <option value="">-- Choose a Module --</option>
        <?php foreach($categories as $category): ?>
            <option value="<?=htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8')?>">
                <?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <label for="image" style="display:block; margin-bottom:5px; font-weight: bold;">Upload Image (Optional):</label>
    <input type="file" name="image" id="image" accept="image/*" style="margin-bottom: 20px;">

    <br>
    
    <input type="submit" name="submit" value="Post Question" style="background: #712147; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
</form>