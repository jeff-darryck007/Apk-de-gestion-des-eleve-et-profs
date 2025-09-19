<?php
    include './conn.php';
    $pdo = Database2::connect(); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $listcour = array();

//insertion

    if(isset($_POST['Envoyer'])){
        $matiere = $_POST['matiere'];
        $salle = $_POST['niveau'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];
        $ens = $_POST['enseignant'];
         //requete
        $sql =$pdo->query( "INSERT INTO  cours ( id_cour ,  matiere ,  heure_debut ,  heure_fin ,  niveau ,  enseignant ) 
        VALUES (NULL,'$matiere','$heure_debut','$heure_fin','$salle','$ens')");

        if($sql->rowCount() > 0){
            echo "Insertion reussi";
            header("Location: add_cour.php");
    }else{
        echo "une erreur est survenue";
    }
}
//suppression
if (isset($_GET['delete_id_cour'])){

    $id_cour = $_GET['delete_id_cour'];
    $sqlo = $pdo->query("DELETE FROM cours where id_cour = '$id_cour'");

if($sqlo){
    echo "suppression reussi";
    header("Location: all_cour.php");
}else{
    echo "echec";
    }
}

// pour l'edition
if (isset($_POST['modifier'])) {
    $matiere = $_POST['matiere'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];
    $classe = $_POST['niveau'];
    $maitre = $_POST['enseignant'];
    $id_cour = $_POST['id_cour'];

    $sqli = $pdo->query("UPDATE  cours  SET  matiere ='$matiere', heure_debut ='$heure_debut', heure_fin ='$heure_fin', niveau = '$classe', enseignant = '$maitre'  WHERE id_cour= $id_cour");

    if ($sqli) {
        echo "Modification reussir";
        header("Location: all_cour.php");
    }else{
        echo "Une erreur est survenue";


    }

}

if (isset($_GET['update_id_cour'])) {
    $id_cour = $_GET['update_id_cour'];

    $sqlm = "SELECT * FROM cours WHERE id_cour = $id_cour";
    $q = $pdo->prepare($sqlm);
    if ( $q->execute()) {
        $listcour = $q->fetch(PDO::FETCH_ASSOC); // Récupère un tableau associatif
    }else{
        echo "Une erreur est survenue lors de la selection";
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <title>gestion cours</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="vendor/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/fontawesome/js/all.min.js"></script>
    <link rel="stylesheet" href="joker.css">
    <script src="vendor/jquery-3.6.0.js"></script>
    <script src="vendor/jquery-ui-1.13.2/jquery-ui.js"></script>
    <link href="style2.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="vendor/DataTables/datatables.min.css">
    <script src="vendor/DataTables/datatables.min.js"></script>
</head>

<body>
    <!-- <div class="background"> -->
        <div class="overlay">
            <?php include 'navbar.php'; ?>
            <?php include 'sidebar.php'; ?>

            <div class="col-sm-9 my-3">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex flex-row-reverse">
                                <span>
                                    <button id="xmark" type="button" class="btn">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </span>
                                <button id="chevron" type="button" class="btn">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="row" style="color: blue;">
                                <h3 class="text-center">Modifier une information</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">
                            <div class="row">
                                <div class="col-sm-6">
                                <?php
                                    if (!empty($listcour)) {  
                                ?>
                                    <form action="" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center"
                                                    style="font-size: small;"><b>Matiere</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="text" name="matiere"  class="form-control form-control-sm" value="<?php echo $listcour ['matiere'] ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Heure_debut</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="time" name="heure_debut"  class="form-control form-control-sm" value="<?php echo $listcour ['heure_debut'] ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date_naissance" class="px-5"
                                                    style="font-size: small;"><b>Heure_fin</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="time" name="heure_fin"  class="form-control form-control-sm" value="<?php echo $listcour ['heure_fin'] ?>" required >
                                            </div>
                                        </div><br>
                                </div>

                                <div class="col-sm-6">
                                <div class="row text-dark">
                                            <div class="col-sm-3">
                                                <label for="date_naissance" class="px-5"
                                                    style="font-size: small;"><b>Classe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="text" name="niveau"  class="form-control form-control-sm" value="<?php echo $listcour ['niveau'] ?>" required >
                                            </div>
                                        </div><br>
                                        <input type="text" name="id_cour" hidden value="<?php echo $listcour['id_cour']; ?>" required  >
                                        <div class="row text-dark">
                                            <div class="col-sm-3">
                                                <label for="date_naissance" class="px-5"
                                                    style="font-size: small;"><b>Maitre</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="text" name="enseignant"  class="form-control form-control-sm" value="<?php echo $listcour ['enseignant'] ?>" required >
                                            </div>
                                        </div><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center text-black">
                                    <button type="submit" name="modifier"
                                        class="btn btn-primary">Modifier</button><br><br>
                                </div>
                                <?php
                                    } else {
                                        echo "Aucun aucun cours trouvée.";
                                    }
                                    ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>