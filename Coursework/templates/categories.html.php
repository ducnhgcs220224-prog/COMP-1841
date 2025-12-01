<h2>Manage Modules</h2>
<p><a href="addcategory.php" class="btn">Add new Module</a></p>

<table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background-color: #712147; color: white;">
            <th>Module Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?></td>
            <td>
                <a href="editcategory.php?id=<?=$category['id']?>">Edit</a>
                |
                <form action="deletecategory.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?=$category['id']?>">
                    <input type="submit" value="Delete" onclick="return confirm('Delete this module?');" style="background:none; border:none; color:red; text-decoration:underline; cursor:pointer;">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>