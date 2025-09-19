<?php 
    include './conn.php';
    $pdo = Database2::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//insertion 
        if(isset($_POST['envoyer'])){

            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $telephone = $_POST['telephone'];
            $id_ens = $_POST['id_ens'];
            $email = $_POST['email'];
            $status = $_POST['status'];

            //requete
            $sql_ens = "INSERT INTO  enseignants (id_ens ,  nom ,  prenom ,  telephone ,  email ,  status) 
            VALUES (NULL,'$nom','$prenom','$telephone','$email','$status')"; 
            
    //execution
    $q = $pdo->prepare($sql_ens);

    //affichage
    if( $q->execute()) {
        echo "Insertion reussir";
        header("Location: Add_teacher.php");
    }else{
        echo "Echec de l'insertion";
        
    }
    //deconnecxion
    Database2::disconnect();

        }   

       // suppression

if (isset($_GET['delete_id_ens'])){

    $id_ens = $_GET['delete_id_ens'];
    $sqlo = $pdo->query("DELETE FROM enseignants where id_ens = '$id_ens'");

if($sqlo){
    echo "suppression reussi";
    header("Location: all_teachers.php");
}else{
    echo "echec";
    }
}

// pour l'edition
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $id_ens = $_POST['id_ens'];

    $sqli = $pdo->query("UPDATE  enseignants  SET  nom ='$nom', prenom ='$prenom', telephone ='$telephone'  WHERE id_ens= $id_ens");

    if ($sqli) {
        echo "Modification reussir";
        header("Location: all_teachers.php");
    }else{
        echo "Une erreur est survenue";


    }

}

?>