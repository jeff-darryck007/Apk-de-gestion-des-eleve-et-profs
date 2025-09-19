<?php
            include './conn.php';
            $pdo = Database2::connect(); 
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
            $listeleve = array();
        
            if (isset($_GET['update_id_eleve'])) {
                $id_eleve = $_GET['update_id_eleve'];
        
                $sql = "SELECT * FROM eleves WHERE id_eleve = $id_eleve";
                $q = $pdo->prepare($sql);
                if ( $q->execute()) {
                    $listeleve = $q->fetch(PDO::FETCH_ASSOC); // Récupère un tableau associatif
                }else{
                    echo "Une erreur est survenue lors de la selection";
                }
            }

            //$nu = $pdo->query('SELECT id_salle, niveau FROM salle');
            //$niveau = $nu->fetchAll();
        ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Modifeir Eleves</title>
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
                                <h3 class="text-center">Modifier une Information</h3>
                                <hr>
                            </div>
                        </div><br>
                        <div class="body">     
                            <div class="row">
                                <div class="col-sm-6">
                                <?php
                                    if (!empty($listeleve)) { // Vérifiez si $listeleve est défini
                                ?>
                                    <form action="./traitement_eleve.php" method="POST">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom" class="px-5 text-center" style="font-size: small;"><b>Nom</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" name="nom" class="form-control form-control-sm" value="<?php echo $listeleve['nom']; ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="prenom" class="px-5" style="font-size: small;"><b>Prénoms</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" name="prenom" class="form-control form-control-sm" value="<?php echo $listeleve['prenom']; ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="date_naissance" class="px-5" style="font-size: small;"><b>Date de naissance</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="date" name="date_naissance" class="form-control form-control-sm" value="<?php echo $listeleve['date_naissance']; ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="nom_parent" class="px-5" style="font-size: small;"><b>Nom parent</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" name="nom_parent" class="form-control form-control-sm" value="<?php echo $listeleve['nom_parent']; ?>" required >
                                            </div>
                                        </div><br>
                                    </div>  
                                    <div class="col-sm-6">
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="sexe" class="px-5" style="font-size: small;"><b>Sexe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" name="sexe" value="<?php echo $listeleve['sexe']; ?>" required >
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="id_salle" class="px-5" style="font-size: small;"><b>Classe</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" name="niveau" value="<?php echo $listeleve['niveau']; ?>" required > 
                                            </div>
                                        </div><br>
                                        <div class="row text-dark">
                                            <div class="col-sm-4">
                                                <label for="id_salle" class="px-5" style="font-size: small;"><b>N°_parent</b></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control form-control-sm" name="telephone_parent" value="<?php echo $listeleve['telephone_parent']; ?>" required > 
                                            </div>
                                        </div><br>
                                        <input type="text" name="id_eleve" hidden value="<?php echo $listeleve['id_eleve']; ?>" required  >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 text-center text-black">
                                        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button><br><br>
                                    </div>
                                    <?php
                                        } else {
                                            echo "Aucun eleve trouvée.";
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