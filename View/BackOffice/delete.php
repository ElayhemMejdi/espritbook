<?php
require_once "../../Controller/BookController.php";

if (isset($_GET['id'])) {
    $c = new BookController();
    $c->deleteBook($_GET['id']);
}

header("Location: showBook.php");
exit;
?>
