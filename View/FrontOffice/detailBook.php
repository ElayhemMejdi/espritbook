<?php
require_once "../../config.php";

$db = config::getConnexion();

$sql = "SELECT book.*, category.name AS category_name
        FROM book
        INNER JOIN category ON book.category_id = category.id
        WHERE book.id = ?";

$stmt = $db->prepare($sql);
$stmt->execute([$_GET['id']]);

$book = $stmt->fetch();
?>

<h1>Book Detail</h1>

<?php if($book){ ?>

<p><strong>Title:</strong> <?= $book['title'] ?></p>
<p><strong>Author:</strong> <?= $book['author'] ?></p>
<p><strong>Date:</strong> <?= $book['publication_date'] ?></p>
<p><strong>Language:</strong> <?= $book['language'] ?></p>
<p><strong>Status:</strong> <?= $book['status'] ?></p>
<p><strong>Copies:</strong> <?= $book['number_of_copies'] ?></p>
<p><strong>Category:</strong> <?= $book['category_name'] ?></p>

<p><a href="listBooks.php">⬅ Back</a></p>

<?php } else { ?>
<p>Book not found</p>
<?php } ?>