<h2 style="color: #712147; margin-bottom: 20px;">Edit User Account</h2>

<form action="" method="post" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px;">
    
    <input type="hidden" name="id" value="<?=$author['id']?>">

    <label for="name" style="display:block; margin-bottom:5px; font-weight:bold;">Name:</label>
    <input type="text" name="name" id="name" value="<?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>" required style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <label for="email" style="display:block; margin-bottom:5px; font-weight:bold;">Email:</label>
    <input type="email" name="email" id="email" value="<?=htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8')?>" required style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <label for="password" style="display:block; margin-bottom:5px; font-weight:bold;">New Password (Optional):</label>
    <input type="password" name="password" id="password" placeholder="Leave blank to keep current password" style="width: 100%; padding: 8px; margin-bottom: 5px; border: 1px solid #ccc; border-radius: 4px;">
    <p style="font-size: 0.85em; color: #666; margin-bottom: 20px;">Only fill this field if you want to change the password.</p>

    <input type="submit" name="submit" value="Update User" style="background: #712147; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
</form>