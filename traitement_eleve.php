<?php
    include './conn.php';
    $pdo = Database2::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if(isset($_POST['Envoyer'])){

        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $date_naissance = $_POST['date_naissance'];
        $sexe = $_POST['sexe'];
        $imag = $_FILES['imag'];
        $niv = $_POST['niveau'];
        $par = $_POST['nom_parent'];
        $tel = $_POST['telephone_parent'];
        $id_eleve = $_POST['id_eleve'];

        //verification des extension
        $extension = pathinfo($imag['name'], PATHINFO_EXTENSION);
        $extension_autorisees = ['jpg', 'jpeg', 'png', 'gif'];

        if(in_array($extension, $extension_autorisees)){
            $nom_fichier = uniqid() . '.' . $extension;
            $chemin = 'images/' . $nom_fichier;
            
            //deplacement du fichier
            if(move_uploaded_file($imag['tmp_name'], $chemin)){
                 //requete
                $sql = "INSERT INTO  eleves ( id_eleve ,  nom ,  prenom ,  date_naissance ,  sexe ,  imag , niveau, nom_parent, telephone_parent) 
        VALUES (NULL,'$nom','$prenom','$date_naissance','$sexe','$imag','$niv','$par','$tel')";

//execution
    $q = $pdo->prepare($sql);

    //affichage
    if( $q->execute()) {
        echo "Insertion reussir";
        header("Location: add_eleve.php");
    }else{
        echo "Echec de l'insertion";
        
    }
            }else{
                echo "Erreur de deplacement";
            }
        }else{
            echo "Extension non autorisée";
        }
    }
    //deconnecxion
    Database2::disconnect();
//recuperation du parent
$nom_parent = $_POST["nom_"];

    // suppression

if (isset($_GET['delete_id_eleve'])){

    $id_eleve = $_GET['delete_id_eleve'];
    $sql_eleve = $pdo->query("DELETE FROM eleves where id_eleve = '$id_eleve'");

if($sql_eleve){
    echo "suppression reussi";
    header("Location: liste_eleve.php");
}else{
    echo "echec";
    }
}

// pour l'edition
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $parent = $_POST['nom_parent'];
    $telephone = $_POST['telephone_parent'];
    $id_eleve = $_POST['id_eleve'];
    $id_salle = $_POST['niveau'];

    $sql_up = $pdo->query("UPDATE eleves SET nom ='$nom', prenom='$prenom', date_naissance ='$date_naissance', sexe = '$sexe', niveau = '$id_salle', nom_parent = '$parent', telephone_parent = '$telephone' WHERE id_eleve=$id_eleve");

    if ($sql_up->rowCount() > 0) {
        echo "Modification reussir";
        header("Location: liste_eleve.php");
    }else{
        echo "Une erreur est survenue ou aucune donnée n'a été modifiée";

    }
}




?>