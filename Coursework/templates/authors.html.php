<h2>Manage User Accounts</h2>
<p><a href="addauthor.php" class="btn">Add new User</a></p>

<table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background-color: #712147; color: white;">
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($authors as $author): ?>
        <tr>
            <td><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></td>
            <td><?=htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8')?></td>
            <td>
                <a href="editauthor.php?id=<?=$author['id']?>">Edit</a> 
                | 
                <form action="deleteauthor.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?=$author['id']?>">
                    <input type="submit" value="Delete" onclick="return confirm('Delete this user?');" style="background:none; border:none; color:red; text-decoration:underline; cursor:pointer;">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>