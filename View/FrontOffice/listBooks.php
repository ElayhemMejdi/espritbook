<?php
require_once "../../config.php";

$db = config::getConnexion();

$sql = "SELECT book.id, book.title, book.author, category.name AS category_name
        FROM book
        INNER JOIN category ON book.category_id = category.id";

$list = $db->query($sql);
?>

<h1>Books (Front Office)</h1>

<table border="1">
<tr>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php foreach($list as $b){ ?>
<tr>
<td><?= $b['title'] ?></td>
<td><?= $b['author'] ?></td>
<td><?= $b['category_name'] ?></td>
<td><a href="detailBook.php?id=<?= $b['id'] ?>">View</a></td>
</tr>
<?php } ?>

</table>