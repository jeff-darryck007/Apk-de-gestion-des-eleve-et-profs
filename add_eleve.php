<?php
    include './connect.php';
    //recuperation des niveau
    $nu = $conn->query('SELECT id_salle, niveau FROM salle');
    $niveau = $nu->fetchAll();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Inscription des élèves</title>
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
                                <h3 class="text-center">Enregistrer un élève</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="cbody">     
                            <div class="row">
                                <div class="col-sm-6">
                                    <form action="./traitement_eleve.php" method="POST" enctype="multipart/form-data">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center" style="font-size: small;"><b>Nom</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="text" name="nom" class="form-control form-control-sm" placeholder="Nom">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5" style="font-size: small;"><b>Prénoms</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="text" name="prenom" class="form-control form-control-sm" placeholder="Prénom">
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date_naissance" class="px-5" style="font-size: small;"><b>Date de naissance</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input required type="date" name="date_naissance" class="form-control form-control-sm">
                                            </div><br><br>
                                                <div class="row text-dark">
                                                <div class="col-sm-4">
                                                <label for="parent" class="px-5" style="font-size: small;"><b>Nom Parent</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input  required  type="text" class="form-control form-control-sm" name="nom_parent" placeholder="nom du parent.....">
                                            </div>
                                        </div>
                                        </div><br>
                                    </div>  
                                    
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="sexe" class="px-5" style="font-size: small;"><b>Sexe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input  required  type="text" class="form-control form-control-sm" name="sexe" placeholder="Sexe">
                                            </div>
                                        </div><br>
                                        <input type="hidden" name="id_eleve" value="1">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="id_salle" class="px-5" style="font-size: small;"><b>Classe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <select id="id_salle" name="niveau">
                                                <option value="">-- Choisissez une classe--</option>
                                                    <?php foreach($niveau as $yo){ ?>
                                                        <option value="<?= htmlspecialchars($yo['niveau']) ?>"><?= htmlspecialchars($yo['niveau']) ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="imag" class="px-5" style="font-size: small;"><b>Photo</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                            <input type="file" name="imag" accept="image/*" required> <!-- Assurez-vous que le nom est "imag" -->
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="tel" class="px-5" style="font-size: small;"><b>N°_parent</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="number" name="telephone_parent" class="form-control form-control-sm" placeholder="6.........">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 text-center text-black">
                                        <button type="reset" class="btn btn-warning">Annuler</button>
                                        <button type="submit" name="Envoyer" class="btn btn-primary">Enregistrer</button><br><br>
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
