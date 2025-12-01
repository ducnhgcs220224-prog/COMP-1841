<h2 style="color: #712147;">Add New User Account</h2>

<form action="" method="post" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 600px;">
    
    <label for="name" style="display:block; margin-bottom:5px; font-weight:bold;">Name:</label>
    <input type="text" name="name" id="name" required placeholder="Enter full name" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <label for="email" style="display:block; margin-bottom:5px; font-weight:bold;">Email:</label>
    <input type="email" name="email" id="email" required placeholder="Enter email address" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
    
    <label for="password" style="display:block; margin-bottom:5px; font-weight:bold;">Password:</label>
    <input type="password" name="password" id="password" required placeholder="Create a password" style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">

    <input type="submit" name="submit" value="Create User" style="background: #712147; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">
</form>