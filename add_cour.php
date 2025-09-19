<?php
    include './connect.php';
       //recuperation des niveau
    $nu = $conn->query('SELECT id_salle, niveau FROM salle');
    $niveau = $nu->fetchAll();

    //recuperation des enseignants
    $en = $conn->query('SELECT id_ens, nom, prenom  FROM enseignants');
    $all = $en->fetchAll();

    if(isset($_POST['Envoyer'])){
        $matiere = $_POST['matiere'];
        $salle = $_POST['niveau'];
        $heure_debut = $_POST['heure_debut'];
        $heure_fin = $_POST['heure_fin'];
        $ens = $_POST['enseignant'];
         //requete
        $sql =$conn->query( "INSERT INTO  cours ( id_cour ,  matiere ,  heure_debut ,  heure_fin ,  niveau ,  enseignant ) 
        VALUES (NULL,'$matiere','$heure_debut','$heure_fin','$salle','$ens')");

        if($sql->rowCount() > 0){
            echo "Insertion reussi";
            header("Location: add_cour.php");
    }else{
        echo "une erreur est survenue";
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
    <div class="background">  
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
                                <h3 class="text-center">Enregistrer un cours</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">
                            <div class="row">
                                <div class="col-sm-6">
                                    <form action="" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center"
                                                    style="font-size: small;"><b>Matiere</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="text" name="matiere" class="form-control form-control-sm"
                                                    placeholder="Nom de la matiere">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5"
                                                    style="font-size: small;"><b>Heure_debut</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="time" name="heure_debut"
                                                    class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date_naissance" class="px-5"
                                                    style="font-size: small;"><b>Heure_fin</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="time" name="heure_fin"
                                                    class="form-control form-control-sm">
                                            </div>
                                        </div><br>
                                </div>

                                <div class="col-sm-6">
                                    <div class="row text-dark">
                                        <div class="col-sm-4">
                                            <label for="sexe" class="px-5"
                                                style="font-size: small;"><b>Classe</b></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <select id="id_salle" name="niveau">
                                                <?php foreach($niveau as $yo){ ?>
                                                <option value="<?= htmlspecialchars($yo['niveau']) ?>">
                                                    <?= htmlspecialchars($yo['niveau']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div><br>
                                    <div class="row text-dark">
                                        <div class="col-sm-4">
                                            <label for="id_salle" class="px-5"
                                                style="font-size: small;"><b>Maitre</b></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <select id="id_ens" name="enseignant">
                                                <?php foreach($all as $y){ ?>
                                                <option value="<?= htmlspecialchars($y['nom']) ?>">
                                                    <?= htmlspecialchars($y['nom']) ?>
                                                    <?= htmlspecialchars($y['prenom']) ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-center text-black">
                                    <button type="reset" class="btn btn-warning">Annuler</button>
                                    <button type="submit" name="Envoyer"
                                        class="btn btn-primary">Enregistrer</button><br><br>
                                </div>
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
