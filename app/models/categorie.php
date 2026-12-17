<?php
    function liste_categories(){
        $db = new PDO('sqlite:' . __DIR__ . '/../../data/shop.db');
        $sql = "SELECT * FROM categorie";
        $stmt = $db->query($sql);
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $categories; 
    }
?>