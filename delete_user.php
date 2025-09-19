<?php
    include './conn.php';
    $pdo = Database2::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //suppresion
if (isset($_GET['delete_id'])){

    $id_user = $_GET['delete_id'];
    $sql_user = $pdo->query("DELETE FROM utilisateurs where id_uti = '$id_user'");

if($sql_user){
    echo "suppression reussi";
    header("Location: all_user.php");
}else{
    echo "echec";
    }
}

// pour l'edition
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $motdepasse = $_POST['motdepasse'];
    $role = $_POST['rolle'];
    $id_uti = $_POST['id_uti'];

    $sql_up = $pdo->query("UPDATE utilisateurs SET nom ='$nom', motdepasse='$motdepasse', rolle ='$role'  WHERE id_uti = $id_uti");
    if ($sql_up->rowCount() > 0) {
        echo "Modification reussir";
        header("Location: all_user.php");
    }else{
        echo "Une erreur est survenue ou aucune donnée n'a été modifiée";

    }
}
?>