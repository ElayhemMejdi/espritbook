<?php
class Book {

    private $title;
    private $author;
    private $publicationDate;
    private $language;
    private $status;
    private $copies;
    private $category;

    public function __construct($t,$a,$d,$l,$s,$c,$cat){
        $this->title = $t;
        $this->author = $a;
        $this->publicationDate = $d;
        $this->language = $l;
        $this->status = $s;
        $this->copies = $c;
        $this->category = $cat;
    }

    // 🔥 getters (المهمين)
    public function getTitle(){
        return $this->title;
    }

    public function getAuthor(){
        return $this->author;
    }

    public function getDate(){
        return $this->publicationDate;
    }

    public function getLanguage(){
        return $this->language;
    }

    public function getStatus(){
        return $this->status;
    }

    public function getCopies(){
        return $this->copies;
    }

    public function getCategory(){
        return $this->category;
    }
}
?>