<?php
    $dsn = "mysql:host=localhost;dbname=auth_db;port=3306;charset=utf8";
    $user = "root";
    $password = "";

    try{
        $pdo = new PDO($dsn, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e){
        die("Erreur de connexion: " . $e->getMessage());
    }
?>