<?php 
//si la connexion échoue l'erreur sera attrapé et affiché
    try{
        $conn = new PDO("mysql:host=localhost;dbname=school", "root", "");
//on lance les exceptions en cas d'erreur
        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        // echo "Connexion reussi</br></br>";

    }catch(PDOException $e){

        die("ehec de la connexion: " .$e->getMessage());
    }
?>