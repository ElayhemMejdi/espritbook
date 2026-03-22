<?php
require_once "../../Model/Book.php";
require_once "../../Controller/BookController.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $book = new Book(
        $_POST['title'],
        $_POST['author'],
        $_POST['publicationDate'],
        $_POST['language'],
        $_POST['status'],
        $_POST['copies'],
        $_POST['category']
    );

    $controller = new BookController();
    $controller->addBook($book);

    header("Location: showBook.php");
    exit;
}
?>