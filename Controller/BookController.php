<?php
require_once __DIR__ . "/../config.php";

class BookController {

    
    public function addBook($book){
        $db = config::getConnexion();

        $sql = "INSERT INTO book 
(title, author, publication_date, language, status, number_of_copies, category_id)
VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $book->getTitle(),
            $book->getAuthor(),
            $book->getDate(),
            $book->getLanguage(),
            $book->getStatus(),
            $book->getCopies(),
            $book->getCategory()
        ]);
    }

   
    public function listBooks(){
        $db = config::getConnexion();
        return $db->query("SELECT * FROM book");
    }

 
    public function deleteBook($id){
        $db = config::getConnexion();

        $sql = "DELETE FROM book WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>