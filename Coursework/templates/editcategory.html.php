<h2 style="color: #712147;">Edit Module</h2>

<form action="" method="post" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px;">
    <input type="hidden" name="id" value="<?=$category['id']?>">

    <label for="categoryName" style="display:block; margin-bottom:5px; font-weight:bold;">Module Name:</label>
    <input type="text" name="categoryName" id="categoryName" value="<?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?>" required style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">
    
    <input type="submit" name="submit" value="Update Module" style="background: #712147; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
</form>