<?php
    include './conn.php';
    $pdo = Database2::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    //enregistrer des salle
    if(isset($_POST['Envoyer'])){
        $niveau = $_POST['niveau'];
        $id_salle = $_POST['id_salle'];


        $sql = $pdo->query("INSERT INTO  salle ( id_salle ,  niveau ) VALUES (NULL,'$niveau')");

        if($sql){
            echo 'insertion reussi';
            header("Location: add_salle.php");
        }else{
            echo 'echec insertion';
        }
    }

    //supprimer une salle

if(isset($_GET['delete_id_salle'])){
    $id_salle = $_GET['delete_id_salle'];
    //$niveau = $_GET['nivveau'];

    $sqlx = $pdo->query("DELETE FROM salle WHERE id_salle = '$id_salle'");

    if($sqlx){
        echo 'suppression reussi';
        header("Location: all_salle.php");
    }else{
        echo 'echec suppresion';
    }
}

//pour l'edition

if(isset($_POST['modifier'])){
    $id_salle = $_POST['id_salle'];
    $niveau = $_POST['niveau'];

    $sqlu = $pdo->query("UPDATE  salle  SET  id_salle ='$id_salle', niveau ='$niveau' WHERE id_salle = $id_salle");

    if($sqlu){
        echo 'mis a jour reussi';
        header("Location: all_salle.php");
    }else{
        echo 'echec de mis a jour';
    }
}



?>