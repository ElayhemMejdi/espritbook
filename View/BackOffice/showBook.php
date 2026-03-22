<?php
require_once "../../config.php";

$db = config::getConnexion();

$sql = "SELECT book.id, book.title, book.author, book.number_of_copies, category.name AS category_name
        FROM book
        LEFT JOIN category ON book.category_id = category.id";

$list = $db->query($sql);
?>

<h1>Liste des livres</h1>

<table border="1">
<tr>
<th>Title</th>
<th>Author</th>
<th>Copies</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php foreach($list as $b){ ?>
<tr>
<td><?= $b['title'] ?></td>
<td><?= $b['author'] ?></td>
<td><?= $b['number_of_copies'] ?></td>
<td><?= $b['category_name'] ?></td>
<td>
<a href="delete.php?id=<?= $b['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>