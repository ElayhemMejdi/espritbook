<?php
class config {
    public static function getConnexion(){
        try{
            $pdo = new PDO("mysql:host=localhost;dbname=espritbook","root","");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }catch(Exception $e){
            die("DB Error: " . $e->getMessage());
        }
    }
}
?>
